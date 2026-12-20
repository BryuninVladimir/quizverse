(function () {
    'use strict';
    const TOKEN_KEY = 'qv_token';
    let storage = null;
    try { storage = window.localStorage; } catch (e) { /* private browsing can block storage */ }
    let token = null;
    try { token = storage && storage.getItem(TOKEN_KEY); } catch (e) { /* use a session token */ }
    if (!token) {
        token = (window.crypto && crypto.randomUUID)
            ? crypto.randomUUID()
            : Date.now() + '-' + Math.random().toString(36).slice(2);
        try { if (storage) storage.setItem(TOKEN_KEY, token); } catch (e) { /* token remains valid for this page session */ }
    }

    async function request(url, opts) {
        opts = opts || {};
        const method = opts.method || 'GET';
        const body = opts.body || null;
        const headers = {
            'Content-Type': 'application/json',
            'X-Player-Token': token,
            'Accept': 'application/json',
        };
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (csrfMeta) headers['X-CSRF-Token'] = csrfMeta.content;

        let res;
        try {
            res = await fetch(url, {
                method: method,
                headers: headers,
                body: body ? JSON.stringify(body) : undefined,
            });
        } catch (e) {
            throw new Error('Сетевая ошибка: ' + e.message);
        }
        let data = {};
        try { data = await res.json(); } catch (e) { /* not json */ }
        if (!res.ok) {
            throw new Error(data.message || data.error || ('HTTP ' + res.status));
        }
        return data;
    }

    window.QuizApi = {
        token: token,
        get: function (url) { return request(url); },
        post: function (url, body) { return request(url, { method: 'POST', body: body }); },
    };
})();
