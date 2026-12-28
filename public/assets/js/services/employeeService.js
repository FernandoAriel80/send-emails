export async function createEmployee(data) {
  const response = await fetch("/admin/employee", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);

    if (response.status === 422) {
      throw { status: 422, errors: errorBody };
    }

    if (response.status === 400) {
      throw { status: 400, errors: errorBody };
    }

    throw {
      status: response.status,
      message: errorBody?.message || "Error desconocido",
    };
  }
  return await response.json();
}

export async function updateEmployee(id, data) {
  const response = await fetch(`/admin/employee/${id}`, {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);

    if (response.status === 422) {
      throw { status: 422, errors: errorBody };
    }

    if (response.status === 400) {
      throw { status: 400, errors: errorBody };
    }

    throw {
      status: response.status,
      message: errorBody?.message || "Error desconocido",
    };
  }
  return await response.json();
}

export async function updateEmployeePassword(id, data) {
  const response = await fetch(`/admin/employee/password/${id}`, {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);

    if (response.status === 422) {
      throw { status: 422, errors: errorBody };
    }

    if (response.status === 400) {
      throw { status: 400, errors: errorBody };
    }

    throw {
      status: response.status,
      message: errorBody?.message || "Error desconocido",
    };
  }
  return await response.json();
}

export async function deleteEmployee(id) {
  const response = await fetch(`/admin/employee/${id}`, {
    method: "DELETE",
  });

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);

    if (response.status === 400) {
      throw { status: 400, errors: errorBody };
    }

    throw {
      status: response.status,
      message: errorBody?.message || "Error desconocido",
    };
  }
  return await response.json();
}
