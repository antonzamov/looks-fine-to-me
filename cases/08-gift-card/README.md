# 8. Pay with a gift card

> Let customers pay with a gift card. Make sure there is enough money on it.

```php
// Make sure there is enough money on the card
if ($balance === false || $balance < $amount) {
    refuse(402, 'There is not enough money on this card');
}

reserve_goods();

db()->prepare('UPDATE gift_cards SET balance = ? WHERE code = ?')->execute([$balance - $amount, $_POST['code']]);
```

Read from top to bottom, this is correct. But a web server does not run a page once from top to bottom. It runs it for many
people at the same time.

## The attack

Send the same payment twice at the same moment. Both requests read a balance of 50 euros, both find it sufficient, both
write 0. Two orders, one card.

While the warehouse is asked, the gap is 30 milliseconds wide. For a script that is plenty.

## The repair

The check and the payment become one statement. The database does one after the other, and the second one finds no row with
enough money on it.

`beginTransaction()` alone is not a repair, although it is often suggested. In MySQL and PostgreSQL both transactions can
still read the old balance. You need `SELECT ... FOR UPDATE`, or the single statement used here.

## In a review

Look for a `SELECT`, an `if` and an `UPDATE` in this order, on anything that can run out: money, stock, seats, coupons, free
trials.
