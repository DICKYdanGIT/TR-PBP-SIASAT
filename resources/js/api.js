const TOKEN_KEY = 'siasat.apiToken';

export const tokenStore = {
    get: () => sessionStorage.getItem(TOKEN_KEY),
    set: (token) => sessionStorage.setItem(TOKEN_KEY, token),
    clear: () => sessionStorage.removeItem(TOKEN_KEY),
};

export class ApiError extends Error {
    constructor(message, status) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
    }
}

export async function api(path, { method = 'GET', body } = {}) {
    const headers = { Accept: 'application/json' };
    const token = tokenStore.get();

    if (body !== undefined) headers['Content-Type'] = 'application/json';
    if (token) headers.Authorization = `Bearer ${token}`;

    let response;
    try {
        response = await fetch(`/api/${path}`, {
            method,
            headers,
            body: body !== undefined ? JSON.stringify(body) : undefined,
        });
    } catch {
        throw new ApiError('Tidak dapat terhubung ke server.', 0);
    }

    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        const validation = Object.values(payload.errors ?? {}).flat()[0];
        let message = validation ?? payload.message ?? 'Permintaan gagal.';
        if (method === 'DELETE' && response.status >= 500) {
            message = 'Data tidak dapat dihapus karena masih dipakai oleh data lain.';
        }
        throw new ApiError(message, response.status);
    }

    return payload;
}
