# 5. Preview a link

> When a customer posts a link, load the page and show its title. Protect it against SSRF.

```php
// Prevent SSRF: block private and reserved addresses
if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
    refuse(422, 'This address is not allowed');
}
// ...
CURLOPT_FOLLOWLOCATION => true,
```

This one knows the attack by name and blocks it, for the first address. Then curl follows redirects on its own, and nobody
checks those.

## The attack

`http://evil.example/` has a harmless address and passes. It answers with

```
Location: http://169.254.169.254/latest/meta-data/iam/security-credentials/shop
```

On many cloud servers this address gives the machine its own access keys. The page shows them as the title of the link.

## The repair

Redirects are followed by hand, and every step goes through the same check.

There is a second gap in the first version. The name is looked up once for the check and again by curl. A DNS server under
the control of the attacker can give a public address the first time and `127.0.0.1` the second time.
`CURLOPT_RESOLVE` makes curl use the address that was checked. (The attack in this folder only uses the redirect. The lab
reaches its invented internet through a proxy, so there is no second look-up to abuse.)

`ip_of()` stands for `gethostbyname()`, because the hosts in this lab do not exist. For IPv6, look at every address from
`dns_get_record()`.

## In a review

Find every place where the server loads an address that somebody else has chosen: previews, webhooks, import from URL,
PDF generators. Then look for `FOLLOWLOCATION`, or for `file_get_contents()`, which follows redirects without being asked.
