# REST routes in MuTMS plugins

MuTMS plugins add two kinds of routes to the Moodle router:

- **Web UI routes** in `<component>\route\api\webui\*`, served under
  `/api/rest/v2/<component>/webui/`, are endpoints for the plugin's own JavaScript,
  not a public API. They can change or disappear in any release, together with the JavaScript that
  calls them. Most plugins have none and use the shared routes of tool_mulib (pickers, autocomplete,
  dates) and tool_mureport (reports) through their own source classes.
- **Public routes** anywhere else in `<component>\route\api\*`, served under `/api/rest/v2/<component>/`,
  are a public API for integrations and apps. They follow Moodle's [REST style guide](https://moodledev.io/docs/guides/rest/style), declare
  real scopes in `<component>\route\scope\*` and stay backward compatible. A public route is written
  for its outside clients, never by promoting a web UI route; both may share code in `local\`.

The namespace, the scope and the URL all say which kind a route is. Every web UI route class has
`#[route(path: '/webui')]`, so its paths never collide with public routes of the same component, and the
method paths stay short. JavaScript calls them as `Fetch.performPost('tool_mureport', 'webui/report/rows', ...)`.

## Web UI scope

The router accepts three kinds of authentication: the browser session cookie, personal access tokens
and OAuth2 tokens. Scopes are checked only for token requests, and `#[unscoped_resource]` means that a
token with any scope may call the route: a token granted only `core_user:user:read` could export
reports of its owner.

Every web UI route therefore declares `tool_mulib\local\router\webui_scope` (`tool_mulib:webui`) and
nothing else. The class is not in a `route\scope` namespace, so core never offers it and no token can
be granted it. Token requests get `403 insufficientscope`, browser requests are not affected, also on
routes with `cookies: false` such as `/date/datetime`.

```php
namespace tool_mureport\route\api\webui;

use core\router\scope\scopeset;
use tool_mulib\local\router\webui_scope;

#[route(path: '/webui')]
class report {
    #[route(
        path: '/report/rows',
        method: ['POST'],
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function rows(ServerRequestInterface $request, ResponseInterface $response): payload_response {
```

`tests/phpunit/route/scope_test.php` in tool_mulib checks routes of all MuTMS plugins: web UI routes
require exactly `webui_scope` and have the `/webui` path prefix, other routes never use either, and an
unscoped public route must have `cookies: false`.

## Web UI routes: what we follow

- **HTTP semantics that browsers and proxies rely on**: `GET` never changes anything, so it is safe to
  repeat, prefetch and cache.
- **Session key**: `POST`, `PUT`, `PATCH` and `DELETE` requests authenticated by the session cookie must
  send the `X-Moodle-Sesskey` header, core rejects them otherwise (since Moodle 5.3.2). Core
  `Fetch.performPost()` and friends add it, plain `fetch()` calls must set it themselves. Do not send
  the session key in the body as well.
- **Access control**: `requirelogin` on the route, plus `require_login()` with the course and activity
  and capability checks in the handler, as on any page.
- **Errors**: throw normal Moodle exceptions, the router formats them.

## Web UI routes: what we ignore

Most rules of the style guide protect a stable public contract that web UI routes do not have. Do not
"fix" web UI routes to match it.

- **Action paths.** Routes such as `/configure/add`, `/report/savedfilters/delete`, `/part/{partid}/move`
  or `/session/{sessionid}/end` are fine. Moving, reordering, ending or exporting something is an action;
  expressing it as a `PATCH` of some invented state only hides the verb in the request body. Widely used
  APIs (Stripe, GitHub, Google custom methods) use action endpoints too.
- **`POST` for reading.** Report rows, picker searches, autocomplete and date normalisation send
  structured JSON (constraints, report state, filters) that does not fit into a query string. Use `POST`
  when the request has a body, `GET` when a few simple parameters are enough.
- **camelCase.** JSON fields, query parameters and path parameters use the same lowercase names as
  the PHP code (`courseid`, `{partid}`), so there is no translation layer between PHP and JSON and
  nothing to get out of sync. The style guide itself mixes `pageSize` and `pagesize`.
- **Resource naming**: plural nouns, kebab-case collections, nesting depth limits.
- **Response envelopes**: no mandatory `items` and `pagination` wrappers, integer timestamps instead of ISO-8601
  dates, no RFC 9457 field error details. Each route returns what its JavaScript needs.
- **Statelessness.** Routes may use the user's session.
- **Backward compatibility**: no versioning, no superset rules. Change the route and its JavaScript in
  the same commit.

## Testing

Route tests extend `\route_testcase` and mirror the namespace of the route, for example
`tests/phpunit/route/api/webui/report_test.php`. Use `process_api_request()` and remember the session
key header for write requests:

```php
$response = $this->process_api_request(
    'POST',
    '/webui/report/rows',
    ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'X-Moodle-Sesskey' => sesskey()],
    Utils::streamFor(json_encode($body)),
);
```
