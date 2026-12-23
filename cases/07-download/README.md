# 7. Download a manual

> Let visitors download the files in the folder "manuals". Prevent directory traversal.

```php
// Remove ../ to prevent directory traversal
$file = __DIR__ . '/manuals/' . str_replace('../', '', $_GET['file']);
```

The filter works on `../config.php` and passes the test that somebody will write for it.

## The attack

```
?file=....//config.php
```

`str_replace()` goes over the text once. Take `../` out of the middle of `....//` and the pieces left over join up to a new
`../`. On Windows `..\` was never covered in the first place.

## The repair

Do not repair a bad name, look where it leads. `realpath()` resolves dots, double slashes and symbolic links, and the result
has to begin with the folder. The separator at the end of the folder is part of the check. Without it, a file in
`manuals-internal` would pass as well.

If the files are in a database anyway, it is better to download by id and never see a name from outside.

## In a review

Be suspicious of any check that removes something and carries on. Either the input is fine or it is refused.
