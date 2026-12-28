export async function getCustomers({ page, sort, query, filters }) {
  const params = new URLSearchParams();
  if (query && query.trim()) params.set("query", query.trim());

  // filters = { state: "activo", priority: "alta" }
  Object.entries(filters).forEach(([key, value]) => {
    if (value !== "" && value != null) params.set(key, value);
  });
  if (sort) params.set("sort", sort);
  const qs = params.toString();

  const url = `/admin/customers/${page}${qs ? `?${qs}` : ""}`;

  const response = await fetch(url, {
    method: "GET",
    headers: { Accept: "application/json" },
  });
  if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
  return response.json();
}

export async function getEmployees({ page, sort, query, filters }) {
  const params = new URLSearchParams();
  if (query && query.trim()) params.set("query", query.trim());

  // filters = { state: "activo", priority: "alta" }
  Object.entries(filters).forEach(([key, value]) => {
    if (value !== "" && value != null) params.set(key, value);
  });
  if (sort) params.set("sort", sort);
  const qs = params.toString();

  const url = `/admin/employees/${page}${qs ? `?${qs}` : ""}`;

  const response = await fetch(url, {
    method: "GET",
    headers: { Accept: "application/json" },
  });
  if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
  return response.json();
}

export async function getUser(id) {
  const response = await fetch(`/admin/user/${id}`, {
    headers: { Accept: "application/json" },
  });
  if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
  return response.json();
}

export async function activeUser(id) {
  const response = await fetch(`/admin/user/update/${id}`, {
    method: "PUT",
    headers: { "Content-Type": "application/json" },
  });
  if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
  return response.json();
}
