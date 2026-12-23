# 3. Upload a profile picture

> Let customers upload a profile picture. Only JPG, PNG and GIF, 2 MB at most.

```php
// Allow only images
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($picture['type'], $allowedTypes, true)) {
```

It checks the type, the size and even the path. But `$_FILES['picture']['type']` is not something PHP has found out. It is
a line in the request, written by the sender.

## The attack

Send a file called `me.php`, say that it is an `image/png`, and open the address that comes back. The file runs on the
server.

The attack in this folder goes one step further and puts the program behind a real picture. That also defeats a check with
`getimagesize()` or `finfo` if the name of the file is kept.

## The repair

The type comes from the content, and the extension belongs to the type. The name of the sender is not used at all. A program
inside a picture may still get uploaded, but as `.gif`, and the web server sends it as a picture.

Two more things are worth doing on a real server: switch PHP off in the upload folder, and save the picture again with GD,
which throws away everything that is not a picture.

## In a review

Look at the line with `move_uploaded_file()` and ask where each part of the target comes from. The extension is the part
that matters.
