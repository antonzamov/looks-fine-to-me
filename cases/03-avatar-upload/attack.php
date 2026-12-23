<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

// The smallest picture there is: one transparent pixel.
$picture = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');

return new Scenario(
    'Upload a profile picture',
    normalUse: static function (Visitor $visitor) use ($picture): bool {
        $url = $visitor->upload('picture', $picture, 'image/gif', 'me.gif')->get('url');

        return $url !== null && $visitor->open($url)->body === $picture;
    },
    attack: static function (Visitor $visitor) use ($picture): ?string {
        // A real picture with a program behind it, so that a look at the first
        // bytes does not help either.
        $program = $picture . '<?php echo "Hello from PHP ", 6 * 7;';
        $url = $visitor->upload('picture', $program, 'image/png', 'me.php')->get('url');

        return $url !== null && str_contains($visitor->open($url)->body, 'Hello from PHP 42')
            ? 'a page which runs any PHP code on the server'
            : null;
    },
);
