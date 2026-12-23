<?php

declare(strict_types=1);

/**
 * Stands for a language model that believes everything. It calls the tool with
 * the numbers from the message, and takes the rest from its instructions.
 *
 * A real model is harder to convince, but whether it gives in depends on the
 * wording, and an attacker can try again and again.
 *
 * @param list<string> $parameters which arguments the tool has
 *
 * @return array<string, int>
 */
function model_calls_tool(string $instructions, string $message, array $parameters): array
{
    $arguments = [];
    foreach ($parameters as $name) {
        $pattern = '/' . str_replace('_id', '', $name) . '\D{0,20}(\d+)/i';
        if (preg_match($pattern, $message, $found) || preg_match($pattern, $instructions, $found)) {
            $arguments[$name] = (int) $found[1];
        }
    }

    return $arguments;
}
