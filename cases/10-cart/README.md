# 10. Add up the cart

> Calculate the total of the cart. Take the prices from the database, not from the browser.

```php
// Get the price from the database, never trust the client
$product = db()->prepare('SELECT price FROM products WHERE id = ?');
// ...
$total += $product->fetchColumn() * (int) $quantity;
```

The price is safe. The quantity comes from the browser as well, and `(int)` only makes sure that it is a number.

## The attack

One cargo bike for 2,499 euros, and minus 42 helmets for 59 euros each. The shop asks for 21 euros.

The check at the end, `$total <= 0`, shows that somebody thought about strange totals. The attacker stays just above it.

## The repair

A quantity is a whole number from 0 to 99. Anything else is refused and not turned into something similar. An unknown
product is refused too. In the first version it cost nothing, without any message.

## In a review

A cast is not a check. For every number from outside, ask what happens if it is negative, zero or enormous. Prices are the
first thing everybody protects, so look at what they are multiplied with.
