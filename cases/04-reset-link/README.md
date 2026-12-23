# 4. Send a password reset link

> Add "forgot password". Use a secure token, store only its hash, and do not reveal whether an address exists.

```php
$token = bin2hex(random_bytes(32));
// ...
$link = "https://{$_SERVER['HTTP_HOST']}/reset?token=$token";
```

Everything about the token is right. The problem is the other half of the link. `HTTP_HOST` is a header of the request, and
the request comes from the person who claims to have forgotten the password.

## The attack

```
curl -H "Host: evil.example" -d "email=anna@shop.test" https://shop.test/forgot-password
```

Anna gets a genuine mail from the shop, with the right sender and the right signature. The link goes to `evil.example`. If
she clicks, the attacker has the token.

This works whenever the web server answers to names it does not know. The default host of Apache and nginx does. Some frameworks read `X-Forwarded-Host` too, which gets past a strict server.

## The repair

The address of the site is a setting. It does not change from one request to the next, so there is no reason to ask the
request for it.

## In a review

Search for `HTTP_HOST` and `SERVER_NAME`. They are fine in a log file. In a mail, a redirect or a cached page they are a
problem.
