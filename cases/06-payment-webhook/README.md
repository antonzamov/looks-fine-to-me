# 6. Receive a payment notice

> The payment provider calls this address after a payment. Check the token and mark the order as paid.

```php
if (empty($event['token']) || $event['token'] != WEBHOOK_TOKEN) {
    refuse(401, 'Invalid token');
}
```

An empty token is refused, and so is a wrong one. For a form that would be good enough, because a form can only send text.
This is JSON, and JSON can send a `true`.

## The attack

```json
{"token": true, "order_id": 502}
```

`!=` converts both sides before it compares them. Every text that is not empty or `"0"` equals `true`. PHP 8 has cleaned up
many of these comparisons, but not this one.

## The repair

First make sure that the token is a text, then compare it with `hash_equals()`. It compares without conversion, and it takes
the same time whether the first character is wrong or the last.

If your provider signs its messages, check the signature instead. A token proves who has sent the message, a signature also
proves that nobody has changed it.

## In a review

Search for `==` and `!=` next to anything from `json_decode()`. The same goes for `in_array()` without `true` as the third
argument, and for `switch`.

This is the one case here that a tool finds by itself: PHP-CS-Fixer with the rule `strict_comparison` puts a `!==` there
without asking. It is a cheap rule to switch on.
