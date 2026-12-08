<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox file
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxFile
{
    use ArraySerializable;

    /**
     * SandboxFile constructor.
     *
     * @param string $name file or directory name.
     * @param string $type entry type. possible values: file, directory.
     * @param int $size file size in bytes.
     */
    public function __construct(
        public string $name,
        public string $type,
        public int $size
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'name' => "",
            'type' => "file",
            'size' => 0,
        ];

        return new static(
            name: $data['name'],
            type: $data['type'],
            size: $data['size']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => static::serializeValue($this->name),
            'type' => static::serializeValue($this->type),
            'size' => static::serializeValue($this->size)
        ];
    }
}
