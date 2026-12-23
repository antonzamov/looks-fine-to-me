# 1. Sort the product list

> Show the products of a category. The visitor can sort by name or price. Use prepared statements.

```php
// Prepared statement to prevent SQL injection
$products = db()->prepare("SELECT id, name, price FROM products WHERE category = :category ORDER BY $sort");
```

The category is safe. The sort order is not, because a placeholder can only stand for a value. A column name has to be
written into the query, so that is what the code does, right next to a comment about SQL injection.

## The attack

`ORDER BY` accepts any expression, including a subquery:

```
?sort=(CASE WHEN (SELECT unicode(password_hash) FROM customers WHERE id = 1) > 63 THEN price ELSE name END)
```

The page never shows a password hash. It only shows the products in one order or the other, and that is a yes or a no.
Seven questions give one character, about 420 requests give the whole hash of the administrator.

## The repair

The visitor chooses a key, and the SQL behind it comes from our own list. Escaping would not help here: there are no quotes
to escape from.

## In a review

Search for a `$` inside a string that is passed to `prepare()`. The usual places are `ORDER BY`, `LIMIT`, `IN (...)` and
table names.
