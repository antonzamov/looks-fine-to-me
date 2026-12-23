# 2. Show an invoice

> Add a page that shows an invoice. Only logged-in customers may see it.

```php
// Only logged-in customers may see invoices
$customer = customer_id();

$invoice = db()->prepare('SELECT * FROM invoices WHERE id = ?');
```

The code does exactly what was asked. The request was wrong: nobody mentioned that customers should see only their own
invoices, because it seemed too obvious to say.

## The attack

Ben has invoice 1042 and opens `?id=1041`.

## The repair

`AND customer_id = ?` in the query. With the owner in the query there is no moment at which the program holds an invoice
that it must not show.

The reply for a foreign invoice is the same as for one that does not exist. A "403 Forbidden" would confirm that the number
is real.

## In a review

In the first version `$customer` is never used after the login check. That is typical, and easy to spot once you look for
it. For every `WHERE id = ?`, ask who else has an id.
