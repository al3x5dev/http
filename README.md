# Mk4U\Http

![GitHub Release](https://img.shields.io/github/v/release/al3x5dev/http?include_prereleases&style=flat-square&color=blue)
![GitHub code size in bytes](https://img.shields.io/github/languages/code-size/al3x5dev/http?style=flat-square)
![GitHub License](https://img.shields.io/github/license/al3x5dev/http?style=flat-square)

This small library provides a simple and easy to use interface for creating, sending and receiving HTTP requests and responses. Although many of the concepts of the PSR-7 standard are present in this library, it is not intended to seek compatibility with that recommendation.

## Installation
The installation of this library can be done with Composer:

```bash
composer require mk4u/http
```

## Requirements
- PHP 8.5 or newer with the `curl` and `uri` extensions.
- `ralouphie/getallheaders` is installed as a polyfill for environments where `getallheaders()` is not available.

## Usage
This library provides a variety of functions to simplify the management of the input and output of your application or API. It also provides the essential tools to work efficiently with HTTP protocols.

For more details, please refer to the documentation:
- [Mk4U\Http\Client.php](https://github.com/al3x5dev/http/blob/main/docs/client.md)
- [Mk4U\Http\Cookie.php](https://github.com/al3x5dev/http/blob/main/docs/cookie.md)
- [Mk4U\Http\Headers.php](https://github.com/al3x5dev/http/blob/main/docs/headers.md)
- [Mk4U\Http\Request.php](https://github.com/al3x5dev/http/blob/main/docs/request.md)
- [Mk4U\Http\Response.php](https://github.com/al3x5dev/http/blob/main/docs/response.md)
- [Mk4U\Http\Session.php](https://github.com/al3x5dev/http/blob/main/docs/session.md)
- [Mk4U\Http\Status.php](https://github.com/al3x5dev/http/blob/main/docs/status.md)
- [Mk4U\Http\Stream.php](https://github.com/al3x5dev/http/blob/main/docs/stream.md)
- [Mk4U\Http\UploadedFile.php](https://github.com/al3x5dev/http/blob/main/docs/uploadedfile.md)
- [Mk4U\Http\Uri.php](https://github.com/al3x5dev/http/blob/main/docs/uri.md)

## Tests
Install the development dependencies and run the suite:

```bash
composer install
vendor/bin/phpunit
```

The suite includes unit tests and HTTP integration tests that start a local PHP server automatically.

## Contribute
Your contributions are welcome! If you encounter any problems or have any improvements to suggest, please open an issue or send a pull request.

## License
This project is licensed under the [MIT License](https://github.com/al3x5dev/http?tab=MIT-1-ov-file).

## Contact
If you have any questions or comments, feel free to contact me at [Telegram](http://t.me/al3x5dev).

