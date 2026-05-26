/**
 * assets/js/app.js
 *
 * Global CSRF fetch interceptor with automatic token rotation.
 *
 * WHY THIS IS NEEDED:
 * CI4 regenerates the CSRF hash after every validated POST request.
 * The token rendered at page load becomes stale after the first POST,
 * causing all subsequent POSTs on the same page to 403 without a reload.
 *
 * HOW IT WORKS:
 * 1. Reads the initial token from window.__CSRF_TOKEN__ (set inline in app_main.php).
 * 2. Wraps window.fetch — injects X-CSRF-TOKEN header on every POST.
 * 3. After each POST response, clones the response and reads the JSON.
 * 4. If the controller returned a `csrf_token` field, updates the
 *    in-memory token immediately — no reload needed.
 * 5. The next POST automatically uses the fresh token.
 *
 * CONTROLLER REQUIREMENT:
 * Every POST controller action must include the refreshed token in its JSON response:
 *   'csrf_token' => csrf_hash()
 */
(function () {
    // Seed token is injected as a tiny inline script in app_main.php:
    //   <script>window.__CSRF_TOKEN__ = '<?= csrf_hash() ?>';</script>
    let csrfToken     = window.__CSRF_TOKEN__ || '';
    const csrfHeader  = 'X-CSRF-TOKEN';
    const nativeFetch = window.fetch.bind(window);

    window.fetch = async function (resource, options = {}) {
        const method = (options.method || 'GET').toUpperCase();

        if (method === 'POST') {
            // Caller-supplied headers take precedence (last key wins in Object.assign)
            options.headers = Object.assign(
                { [csrfHeader]: csrfToken },
                options.headers || {}
            );
        }

        const response = await nativeFetch(resource, options);

        // Rotate the token from the response body without consuming the stream
        if (method === 'POST') {
            try {
                const data = await response.clone().json();
                if (data && data.csrf_token) {
                    csrfToken = data.csrf_token;
                }
            } catch (_) {
                // Non-JSON POST response — skip token rotation
            }
        }

        return response;
    };
})();
