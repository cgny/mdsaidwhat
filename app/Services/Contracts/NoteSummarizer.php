<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 10/26/25
 * Time: 12:24 AM
 */

namespace App\Services\Contracts;

interface NoteSummarizer
{
    /**
     * @return array{0:string $summary, 1:array $glossary, 2:array $metadata}
     */
    public function summarize(string $raw): array;
}