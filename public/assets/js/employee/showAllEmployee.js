import { getEmployees } from "../services/adminServices.js";
import { useState } from "../hooks/hook.js";

const tableData = document.getElementById("table-data");
const paginationEl = document.getElementById("pagination");
const [users, setUsers] = useState([]);
const [meta, setMeta] = useState({});

const [page, setPage] = useState(1);
const [query, setQuery] = useState("");
const [filters, setFilters] = useState({ active: "", role: "" });
const [sort, setSort] = useState("created_at_desc");

const setError = () => {
  tableData.innerHTML = `<tr><td colspan="5" class="table-empty table-empty--error">Error al cargar empleados.</td></tr>`;
  paginationEl.innerHTML = "";
};

const escapeHtml = (str) =>
  String(str ?? "").replace(
    /[&<>"']/g,
    (c) =>
      ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
      })[c],
  );

function renderUsers() {
  const list = users.value ?? [];
  if (list.length === 0) {
    tableData.innerHTML = `<tr><td colspan="5" class="table-empty">No hay empleados para mostrar.</td></tr>`;
    return;
  }

  const roleConfig = {
    admin: { label: "Administrador", class: "badge--ok" },
    owner: { label: "Propietario", class: "badge--info" },
    employee: { label: "Empleado", class: "badge--warn" },
  };

  tableData.innerHTML = list
    .map(
      (user) => `
            <tr>
            <td class="cell-truncate"> ${escapeHtml(user.id)}</td>
                <td class="cell-truncate" title="${escapeHtml(user.name)}">${escapeHtml(user.name)}</td>
                <td class="cell-truncate" title="${escapeHtml(user.email)}">${escapeHtml(user.email)}</td>
                <td>
                  <span class="badge ${roleConfig[user.role].class}">${roleConfig[user.role].label}</span>   
                </td>
                <td>
                    <span class="badge ${user.active == 1 ? "badge--ok" : "badge--warn"}">
                        ${user.active == 1 ? "Activo" : "Inactivo"}
                    </span>
                </td>
                <td>${escapeHtml(user.created_at)}</td>
                <td>${user.deleted_at !== null ? escapeHtml(user.deleted_at) : "No borrado"}</td >
        <td>
            <button type="button" class="btn-show pagination-btn" data-user="${escapeHtml(JSON.stringify(user))}" id="open_show_modal">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-collapse preview-icon">
                    <path d="M10 5h11"/><path d="M10 12h11"/><path d="M10 19h11"/><path d="m3 10 3-3-3-3"/>
                    <path d="m3 20 3-3-3-3"/></svg>  
            </button>
            <button type="button" class="btn-edit pagination-btn" data-user="${escapeHtml(JSON.stringify(user))}" id="open_update_modal">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-square-pen preview-icon">
                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" /></svg>
            </button>
        </td>
        <td>
        
        </td>
            </tr >
        `,
    )
    .join("");
}

const renderPagination = () => {
  const m = meta.value;
  if (!m || m.last_page <= 1) {
    paginationEl.innerHTML = "";
    return;
  }

  const from = m.from ?? 0;
  const to = m.to ?? 0;
  const pages = [];
  const current = m.current_page;
  const last = m.last_page;

  const windowStart = Math.max(2, current - 1);
  const windowEnd = Math.min(last - 1, current + 1);

  pages.push(1);
  if (windowStart > 2) pages.push("...");
  for (let i = windowStart; i <= windowEnd; i++) pages.push(i);
  if (windowEnd < last - 1) pages.push("...");
  if (last > 1) pages.push(last);

  paginationEl.innerHTML = `
        <span class="pagination-info">
            Mostrando ${from}–${to} de ${m.total} 
            </span >
        <div class="pagination-controls">
            <button class="pagination-btn" data-page="${current - 1}" ${m.has_prev ? "" : "disabled"} aria-label="Anterior">
                ←
            </button>
            ${pages
              .map((p) =>
                p === "..."
                  ? `<span class="pagination-ellipsis">…</span>`
                  : `<button class="pagination-btn ${p === current ? "is-active" : ""}" data-page="${p}">${p}</button>`,
              )
              .join("")}
            <button class="pagination-btn" data-page="${current + 1}" ${m.has_next ? "" : "disabled"} aria-label="Siguiente">
                →
            </button>
        </div>
        `;

  paginationEl.querySelectorAll("[data-page]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const currentPage = Number(btn.dataset.page);
      if (currentPage && currentPage !== page) nextPage(currentPage);
    });
  });
};

let timer;
const searchSelect = document.getElementById("search-input-id");
searchSelect.addEventListener("input", (e) => {
  const value = e.target.value.trim();
  clearTimeout(timer);
  timer = setTimeout(() => {
    setQuery(value);
    loadUsers();
  }, 400);
});

const activeSelect = document.getElementById("select-active-id");
activeSelect.addEventListener("change", (e) => {
  setFilters({
    ...filters.value,
    active: e.target.value,
  });
  loadUsers();
});

const roleSelect = document.getElementById("select-role-id");
roleSelect.addEventListener("change", (e) => {
  setFilters({
    ...filters.value,
    role: e.target.value,
  });
  loadUsers();
});

const sortSelect = document.getElementById("select-sort-id");
sortSelect.addEventListener("change", (e) => {
  setSort(e.target.value);
  loadUsers();
});

document.getElementById("btn-clear-filters").addEventListener("click", () => {
  searchSelect.value = "";
  activeSelect.value = "";
  roleSelect.value = "";
  sortSelect.value = "";

  setQuery("");
  setFilters({ active: "", role: "" });
  setSort("created_at_desc");
  setPage(1);

  loadUsers();
});

const nextPage = (currentPage) => {
  setPage(currentPage);
  loadUsers();
};

const loadUsers = async () => {
  try {
    const payload = {
      page: page.value,
      query: query.value,
      sort: sort.value,
      filters: filters.value,
    };
    const data = await getEmployees(payload);
    setUsers(data.users.data);
    setMeta(data.users.meta);
  } catch (err) {
    setError();
    return;
  }
  renderUsers();
  renderPagination();
};

document.addEventListener("DOMContentLoaded", () => {
  window.loadEmployeesView = loadUsers;
  loadUsers();
});
