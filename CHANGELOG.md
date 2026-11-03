## version 2.0.0 (November 03, 2026)

**this version contains breaking changes.** in practice, most of them will affect very few users: if you use the library to make requests and read the results from a callback, there is likely nothing you need to change. each entry below says who is actually affected:

### breaking changes

- values starting with `@` are no longer converted to file uploads; a string like `@/etc/passwd` in user-supplied `POST` data would have uploaded that file from the server - passing a `CURLFile` object explicitly is now required instead *- affects you only if you upload files using the `@` syntax*
- replaced trigger_error(E_USER_ERROR) with exceptions in the library, its docs and the examples (E_USER_ERROR is deprecated in PHP 8.4) *- affects you only if you rely on a custom error handler to catch these errors - wrap calls in try/catch instead; the errors were fatal before, so scripts that did not handle them behave the same*
- response bodies are no longer passed through htmlentities() by default; if the fetched data is meant to be processed (JSON, XML, binary), encoding corrupts it *- affects you if you echo response bodies directly into HTML pages - pass true to the constructor to restore the previous behaviour*
- restricted the default allowed protocols to HTTP/HTTPS (FTP/FTPS for ftp_download) to block file:// and other schemes *- affects you only if you request URLs with other schemes - allow them back with the CURLOPT_PROTOCOLS option*
- nested arrays in POST data are now sent as PHP-style fields (a[b]=1) instead of a query string inside a single field *- affects you only if the receiving side was adapted to the old format*
- `proxy` no longer forces tunnelling (CONNECT) for plain HTTP requests, which many proxies refuse; HTTPS requests are always tunnelled as before *- affects you only if your proxy setup relies on tunnelling plain HTTP requests - enable it back with the new 5th argument*
- fixed bug when parsing headers where redirects produced an empty extra header block; entries in `headers['responses']` now shift down by one per redirect *- affects you only if you access `headers['responses']` by numeric index for redirected requests*
- the minimum required PHP version is now 5.4 *- affects you only if you run PHP 5.3, released in 2009*

### other fixes and improvements
- curl_close() is no longer called on PHP 8.0+, where it has no effect and is deprecated since PHP 8.5

- fixed per-request options permanently overwriting instance options and leaking into subsequent requests
- fixed cache key ignoring instance-level options, allowing cached responses to be shared between requests made with different credentials (existing cache files will not be reused and will expire on their own)
- fixed bug where failed requests were also being cached
- fixed bug with request body being dropped for PUT/PATCH/DELETE when CURLOPT_POSTFIELDS is given in per-request options
- fixed bug with get() method appending query string data with a second "?" when the URL already had a query string
- fixed bug with scrape() method returning NULL when called while queue mode was active
- fixed bug with requests being silently dropped (or looping forever with pause_interval) when threads was set to 0 or less
- fixed a few bugs with downloads: file was still empty inside callback, URLs without a path crashed, encoded file names were not decoded
- fixed bug when parsing headers where headers without whitespace after the colon were dropped
- fixed the `body` property of the result object being null instead of an empty string for downloads
- a failure on a cURL multi handle now throws an exception instead of silently dropping all pending requests
- hardened result caching via restricted unserialize, writing cache files atomically, treating corrupt cache files as misses
- cache files are now created with 0644 permissions by default (was 0755) and a cookie file created by the library is readable by its owner only
- the `response` property of the result object now also contains cURL's human readable error message and unknown cURL result codes no longer trigger a warning
- replaced the randomized Internet Explorer 9/10 user agent with a fixed, current Chrome user agent
- we're now letting libcurl advertise all the content encodings it supports instead of hard-coding gzip and deflate
- performance improvements: faster matching of finished requests on PHP 8, and connections are now reused across all requests made through the same instance (including between batches when pause_interval is used)

## version 1.7.0 (January 30, 2025)

- fixed [#54](https://github.com/stefangabos/Zebra_cURL/pull/54) about `CURLOPT_BINARYTRANSFER` being depreacted starting with PHP 8.4; thanks [Alisson Linneker](https://github.com/alissonlinneker) for reporting!

## version 1.6.4 (December 13, 2024)

- correctly fixed issue when `POST` data was given as a nested array for [post](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodpost), [patch](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodpatch) and [put](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodput) methods; see [#53](https://github.com/stefangabos/Zebra_cURL/issues/53) and thanks [frayer-enterprises](https://github.com/frayer-enterprises) for reporting it!

## version 1.6.3 (December 04, 2024)

- fixed issue when `POST` data was given as a nested array for [post](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodpost), [patch](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodpatch) and [put](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodput) methods
- method `scrap` was renamed to `scrape` (the previous method will still work for backwards compatibility); see [#51](https://github.com/stefangabos/Zebra_cURL/issues/51), thanks to [n0nag0n](https://github.com/n0nag0n) for reporting it!
- updated list of possible curl response messages (as per curl version 8.10.1);
- updated CA certificats used in the `examples` folder to their latest version (at the time of writing) of November 26, 2024

## version 1.6.2 (November 25, 2023)

- fixed issue where in case of multiple headers with the same name only the last one would be returned; thanks **Dave Gee** for reporting!
- proxy related information is now available when a proxy is used; thanks to **Dave Gee** for suggesting
- minor bug fixes and source code formatting because we are now using [PHPStan](https://github.com/phpstan/phpstan) for static code analysis and [PHP CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer) for detecting coding standards violations, which are now [PSR12](https://www.php-fig.org/psr/psr-12/)-ish with a few of the rules excluded; this also fixes [#48](https://github.com/stefangabos/Zebra_cURL/issues/48); thanks [MoontoC](https://github.com/MoontoC)!

## version 1.6.1 (May 13, 2022)

- updated list of possible curl response messages; see [#44](https://github.com/stefangabos/Zebra_cURL/issues/44); thanks [Burak BOZ](https://github.com/BurakBoz)!

## version 1.6.0 (March 17, 2022)

- added support for PATCH requests
- the library will not cache results in case the cURL requst returns an error; thanks to **George Adrian** for suggesting

## version 1.5.1 (May 01, 2021)

- fixed compatibility with PHP 8
## version 1.5.0 (September 29, 2020)

- the `get` method now allows passing of query strings in a nicer way
- fixed bug where when passing an associative array as an extra argument to any of the main methods, it would be incorrectly passed forward to the callback function
- fixed bug where not all the formats for URLs described in the documentation were actually supported
- documentation overhaul

## version 1.4.0 (May 8, 2019)

- custom options can now be set for each individual request when processing multiple requests at once; see [this issue](https://github.com/stefangabos/Zebra_cURL/issues/32) for the initial request and see the documentation for the _$urls_ argument in the documentation for the [get()](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodget) method (or any other method where multiple URLs can be specified)
- removed from source code comments and documentation all references to the deprecated [create_function](http://php.net/en/create_function) function
- improved documentation for the [ssl()](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodssl) method and how to easily get a CA certificates bundle to enable communication over HTTPS
- all examples were updated and were made functional again

## version 1.3.4 (May 22, 2017)

- fixed bug when having pauses between batches of requests
- fixed bug with script stopping after first request if the "threads" property was set to 1; thanks to @sbosshardt
- fixed broken file uploads when making POST and PUT requests
- fixed warning that would be shown when POST-ing/PUT-ing raw data; thanks **Sebastian Popa**
- fixed bug where the [header](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodheader) method would only accept an array of URLs or would trigger an error otherwise
- minor source code tweaks
- unnecessary files are no more included when downloading from GitHub or via Composer
- documentation is now available in the repository and on GitHub
- the home of the library is now exclusively on GitHub

## version 1.3.3 (February 11, 2016)

- minimum required PHP version is now 5.3.0 instead of 5.0.3
- fixed a bug where the library would not download files having query strings or hashtags, and triggered warnings instead; thanks **Fshamri**
- fixed a bug which broke the [ftp_download](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodftp_download) method
- fixed an issue where SSL certificate checking (CURLOPT_SSL_VERIFYPEER) was disabled by default; now it is enabled by default; thanks **Daniel Stenberg**
- added [delete](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methoddelete) and [put](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodput) methods for making DELETE and PUT requests
- added [scrap](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodscrape) method for quickly making a single [get](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodget) request without the need of a callback function; thanks **Alexey Dorokhov**
- if caching is enabled but the cache folder doesn't exist, the library will now try and create it before triggering an error; thanks **Alexey Dorokhov**
- removed unused argument for the cookies method; thanks **Székely Dániel**
- updated existing examples and added a new one for scraping a page
- losts of cleanup in the documentation

## version 1.3.2 (January 12, 2016)

- fixed a bug with http_authentication method not working
- fixed handling of edge case HTTP authentication
- fixed a warning message when setting the callback function as a method of a class, but the method was not available
- fixed bug with additional arguments not being passed to the get method
- updated the "post" method so that now arbitrary strings can also be POST-ed (instead of key => value pair only); useful for POST-ing JSON; thanks **Julian Zel**
- added possibility to unset previously set credentials for HTTP authentication
- POST parameters are now in the response as an additional "post" entry in the response array, both as string and as an array (only for POST requests)
- improved debug messages

## version 1.3.1 (February 03, 2015)

- Fixed a bug where setting any value to the "pause_interval" property would result in no requests being processed

## version 1.3.0 (January 31, 2015)

-  changed how the "post" method receives its arguments; **this breaks compatibility with previous versions!**
-  fixed a bug where making mixed calls to the library's method would get you into trouble as options set by one method were not being unset by another
-  all types of requests can now be cached, not just "get" and "header" request
-  URLs can now also be processed in batches with [pause in between](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#var$pause_interval); helpful for relieving stress on servers, if you are processing hundreds or more requests
-  any type of requests can now be processed at once, using the newly added [queue](https://stefangabos.github.io/Zebra_cURL/Zebra_cURL/Zebra_cURL.html#methodqueue) method
-  the library now also sets default value for the CURLOPT_ENCODING option to "gzip,deflate"
-  improved documentation

## version 1.2.1 (November 12, 2014)

- fixed an issue that appeared since PHP 5.3.0 where, because of how [htmlentities](http://php.net/manual/en/function.htmlentities.php) has changed since that version, the body of a fetched page would be an empty string the output would contain invalid code unit sequences within the given encoding (utf-8 in our case)
- fixed an issues in composer.json due to which the class was not registered for autoloading after installation, and the library now explicitly requires lib-curl; thanks to **Igor Denisenko**
- fixed some documentation issues; thanks to **Igor Denisenko**

## version 1.1.0 (June 26, 2014)

- fixed a bug where the "post" method was not working with callback functions
- added a workaround for PHP bug: [https://bugs.php.net/bug.php?id=61141](https://bugs.php.net/bug.php?id=61141); thanks to **Syed I.R**
- custom arguments can now pe passed to the callback functions
- callback functions may now return FALSE instructing the library to not cache the respective request; this makes it easy to retry failed requests without having to clear all cache
- added an example for FTP download

## version 1.0.2 (August 29, 2013)

- fixed a bug where the "type" argument of the "http_authentication" method could not be changed; thanks **apmolsa**
- fixed a bug where the "chmod" argument of the "cache" method could not be changed; thanks **apmolsa**
- fixed a bug where PHP's htmlentities() function was accidentally being run on the response body of downloads
- the constructor now takes one argument specifying whether the response body should be run through PHP's htmlentities() function

## version 1.0.1 (May 30, 2013)

- fixed a bug where in PHP 5.2.7+ the library was triggering fatal error because I was using func_num_args() as an argument to another function
- the project is now also available on [GitHub](https://github.com/stefangabos/Zebra_cURL) and as a [package for Composer](https://packagist.org/packages/stefangabos/zebra_curl)

## version 1.0 (March 02, 2013)

- initial release
