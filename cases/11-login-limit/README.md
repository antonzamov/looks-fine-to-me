# 11. Limit the login attempts

> Block an address after five wrong passwords. It must also work behind a proxy.

```php
// Get the real IP address, even behind a proxy
$address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
```

You find this line, or one like it, in a lot of PHP code. `X-Forwarded-For` does contain the address of the visitor, if a proxy has written
it. If not, it contains what the visitor likes.

## The attack

A new address with every attempt:

```
X-Forwarded-For: 203.0.113.1
X-Forwarded-For: 203.0.113.2
```

The counter never gets past one, and the list of common passwords can run through the night.

## The repair

`REMOTE_ADDR` is the other end of the connection, and nobody can invent that. If a proxy of your own stands in front of the
server, tell the web server about it (`mod_remoteip` in Apache, `real_ip_header` in nginx). It then puts the right address
into `REMOTE_ADDR`, and the code stays as it is.

The repaired version also counts per account, against somebody who really has many addresses. The price is that an attacker
can lock a customer out for 15 minutes. Whether that is acceptable depends on the site.

The attempt is written down before the password is checked. Otherwise a hundred requests at the same moment would all see
a counter of zero, as in [case 8](../08-gift-card).

## In a review

Search for `HTTP_X_FORWARDED_FOR`, `HTTP_CLIENT_IP` and `HTTP_CF_CONNECTING_IP`. In a statistic they do little harm. In a
limit, a block list or an "only from the office" check they are an open door.
