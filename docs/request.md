# Request
The `Request` class allows you to interact with the data coming into your application.

## Usage

There are two ways to create a new Request object, you can create a request based on PHP's superglobal variables, or simply simulate a request:

### Simulating a request
When you simulate a request you must pass as parameters the http method, the uri or a [Uri object](https://github.com/al3x5dev/http/blob/main/docs/uri.md), the headers (optional), the request body (optional) and the protocol version (optional).
```php
require __DIR__ . '/vendor/autoload.php';

$method = 'POST';
$uri = 'http://example.com/api/resource';
$headers = ['Content-Type' => 'application/json'];
$body = json_encode(['key' => 'value']);
$version = '1.1';

$request = new Mk4U\Http\Request($method, $uri, $headers, $body, $version);
```

### Create request based on PHP global variables.
```php
require __DIR__ . '/vendor/autoload.php';

$request = Mk4U\Http\Request::create();
```

The scheme is taken from `HTTPS`, or from `X-Forwarded-Proto` (only when the request comes from a trusted proxy, and only `http`/`https` are accepted). The host is validated and, if configured, checked against `Request::setAllowedHosts()`.

### Returns information for object debugging.
The magic method `__debugInfo` returns an array with information about the HTTP request, including the method, URI, protocol version, headers and content.
```php
var_dump($request);
```

### Method `Request::server(?string $index = null, mixed $default = null, bool $all = false)`.
This static method returns a specific value from the `$_SERVER` array, the entire array, or a default value if the index is not found. The index is case insensitive.

**Parameters:**
- `$index` (string|null): The index to retrieve. If null, returns the entire `$_SERVER` array.
- `$default` (mixed): The default value to return if the index does not exist. Defaults to null.
- `$all` (bool): If true, returns the entire `$_SERVER` array regardless of other parameters.
```php
Request::server();
/* return [
  "HTTP_HOST" => "localhost"
  "REQUEST_METHOD" => "GET"
  "REQUEST_URI" => "/website/"
  ...
]*/

Request::server('REMOTE_ADDR');        // 127.0.0.1
Request::server('remote_addr');        // 127.0.0.1
Request::server('UNKNOWN_KEY');        // null
Request::server('REQUEST_METHOD');        // 'GET'
Request::server('REQUEST_METHOD', 'HEAD');    // 'HEAD'
```

### Methods `Request::setTrustedProxies(array $proxies)` / `Request::getTrustedProxies()`.
Configure the proxies allowed to provide `X-Forwarded-For`, `X-Real-IP` and `X-Forwarded-Proto`. Entries may be plain IPs or CIDR ranges. By default the list is empty, so forwarded headers are ignored (this prevents IP spoofing).

```php
Request::setTrustedProxies(['198.51.100.0/24', '203.0.113.10']);
```

### Methods `Request::setAllowedHosts(array $hosts)` / `Request::getAllowedHosts()`.
Restrict the hosts accepted from the `Host` header. Entries may be exact names or wildcards such as `*.example.com`. When empty, any syntactically valid host is accepted; invalid or disallowed hosts fall back to `SERVER_NAME` (or `localhost`).

```php
Request::setAllowedHosts(['example.com', '*.example.com']);
```

### Method `Request::getClientIp()`.
Returns the client IP address. `REMOTE_ADDR` is always validated. Forwarded headers are only consulted when `REMOTE_ADDR` is a trusted proxy; `X-Forwarded-For` is walked from right to left, skipping trusted hops. Returns `'0.0.0.0'` when no valid IP is available.

```php
Request::getClientIp(); // "203.0.113.5" or "127.0.0.1"
```

### Method `Request::getTarget()`.
Returns the path of the current URI (or '/' if no path is set), including its query string when present.
```php
$request->getTarget();
// return "/" or "/website/" or "/website/?name=param"
```

### Method `Request::setMethod(string $method)`.
This method sets the HTTP method for the current request. Returns the same instance for chaining. This method is case insensitive.
```php
$request->setMethod('GET');
$request->setMethod('get');
```

### Method `Request::hasMethod(string $method)`.
This method checks if the HTTP method of the current request matches the provided method. This method is case insensitive.
```php
$request->hasMethod('GET');  // true
$request->hasMethod('get');  // true
```

### Method `Request::getMethod()`.
Returns the HTTP method used in the request.
```php
$request->getMethod(); // "GET"
```

### Method `Request::setUri(Uri $uri, bool $preserveHost = false)`.
This method sets the [Uri object](https://github.com/al3x5dev/http/blob/main/docs/uri.md) for the current request and optionally preserves the host in the request headers. Returns the same instance for chaining.

**Parameters:**
- `$uri` (Uri): the [Uri object](https://github.com/al3x5dev/http/blob/main/docs/uri.md) to set for the request.
- `$preserveHost` (bool): Indicates whether to preserve the host in the request headers.
```php
$request->setUri($uri);
$request->setUri($uri, true);
```

### Method `Request::getUri()`.
Returns the [Uri object](https://github.com/al3x5dev/http/blob/main/docs/uri.md) associated with the current request.
```php
$request->getUri(); // object(Mk4U\Http\Uri)
```

### Method `Request::isFormData()`.
Determines if the request contains form data (`application/x-www-form-urlencoded` or `multipart/form-data` with POST method).
```php
$request->isFormData(); // true or false
```

### Method `Request::queryData($name, $default)`.
This method gets the query string parameters from the URI. If no parameter name is specified, it returns all values from the superglobal `$_GET`.
 
**Parameters:**
- `$name` (string|null): the name of the parameter to fetch. Default is null.
- `$default` (mixed): The default value to return if the parameter is not present. Defaults to null.
```php
$request->queryData();
/* return [
  "name" => "param"
  ...
] */

$request->queryData('name');
// return "param"

$request->queryData('unavailable','value');
// "value"
```

### Method `Request::inputData($name, $default)`.
This method retrieves the parameters provided in the request body, depending on the content type and request method. Returns the parameters from the request body, either from `$_POST` or from the request body content.

**Parameters:**
- `$name` (string|null): the name of the parameter to retrieve. Default is null.
- `$default` (mixed): The default value to return if the parameter is not present. Defaults to null.
```php
$request->inputData();
/* return [
  "name" => "param"
  ...
] */

$request->inputData('name');
// return "param"

$request->inputData('unavailable','value');
// "value"
```

### Method `Request:: jsonData(bool $assoc = true)`.
This method returns the decoded JSON content if the request content type is *application/json*. Returns the decoded JSON content in array, object or null form.

Parameter:
- `$assoc` (bool): indicates whether to return an associative array. Defaults to true.
```php
$request->jsonData();
/* return [
  "name" => "param"
  ...
] */

$request->jsonData(false);
// return object(name)
```

### Method `Request::rawData()`.
This method returns the raw contents of the request body.
```php
$request->rawData();
// return  "name=param"
```

### Method `Request::files()`.
This method returns an array containing the files uploaded to the server in the current request stored in the [UploadedFile](https://github.com/al3x5dev/http/blob/main/docs/uploadedfile.md) or an empty array if there are no files.
```php
$request->files();
/* return [
  "myfile" => Mk4U\Http\UploadedFile {
    -name: "My Document.docx"
    -type: "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
    +tmp_name: "C:\xampp\tmp\php35E1.tmp"
    -error: 0
    -size: 18289
  }
]*/ 
```