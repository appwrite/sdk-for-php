<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox files list
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxFileList
{
    use ArraySerializable;

    /**
     * SandboxFileList constructor.
     *
     * @param int $total total number of files that matched your query.
     * @param list<SandboxFile> $files list of files.
     */
    public function __construct(
        public int $total,
        public array $files
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'files' => [],
        ];

        return new static(
            total: $data['total'],
            files: is_array($data['files'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(SandboxFile::class, $item),
                    $data['files']
                )
                : $data['files']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'files' => static::serializeValue($this->files)
        ];
    }
}
