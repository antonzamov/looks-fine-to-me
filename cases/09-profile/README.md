# 9. Change the profile

> Save the profile form. Accept only fields that exist in the table.

```php
// Only accept fields that exist in the table, and never the id or the password
$columns = array_column(db()->query('PRAGMA table_info(customers)')->fetchAll(), 'name');
$changes = array_intersect_key($_POST, array_flip($columns));
unset($changes['id'], $changes['password_hash']);
```

There is no SQL injection here, the column names are real ones. It is short, and it keeps working when the form gets a new
field. It also keeps working when the table gets a new column.

## The attack

The table has a column called `role`. The form does not, but Ben can add one in the developer tools of the browser:

```
name=Ben Stone&role=admin
```

## The repair

A list of the fields a customer may change. It is one more thing to maintain, and that is the point: somebody has to decide
for each field.

The first version has a list too, of the fields which are forbidden. The person who adds the column `credit_limit` next year
will not know about it.

## In a review

Look for loops over `$_POST`, and in frameworks for `$request->all()` that goes straight into a model, or for
`$guarded = []`. When there is a list, check whether it names what is allowed or what is not.
