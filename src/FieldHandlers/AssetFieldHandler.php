<?php

namespace StoryChief\StoryChief\FieldHandlers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Statamic\Entries\Entry;
use Statamic\Facades\AssetContainer;
use Statamic\Fields\Field;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class AssetFieldHandler extends BaseFieldHandler
{

    /** @var string */
    public $file_name;

    /**
     * @inheritdoc
     */
    public function __construct(
      Entry $entry,
      Field $field,
      array $payload,
      $payload_value
    ) {
        parent::__construct($entry, $field, $payload, $payload_value);

        $this->file_name = basename($payload_value);
    }

    /**
     * @inheritdoc
     *
     * @return string|string[]|null
     */
    public function getValue()
    {
        if (!filter_var($this->payload_value, FILTER_VALIDATE_URL)) {
            return null;
        }

        $assetContainer = AssetContainer::findByHandle(
          Arr::get($this->field->config(), 'container')
        );

        $folder = trim(Arr::get($this->field->config(), 'folder', ''), '/');
        $assetPath = $folder
          ? "$folder/$this->file_name"
          : $this->file_name;

        /** @var \Statamic\Assets\Asset $asset */
        $asset = $assetContainer->makeAsset($assetPath);

        $path = $this->createTempFile();

        try {
            $uploaded_file = new UploadedFile($path, $this->file_name);
            $asset->upload($uploaded_file)->save();
        } finally {
            $this->deleteTempFile($path);
        }

        return Arr::get($this->field->config(), 'max_files') === 1
          ? $asset->path()
          : [$asset->path()];
    }

    /**
     * @return string
     */
    protected function createTempFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'storychief_');

        if ($path === false) {
            throw new \RuntimeException('Could not create a temporary file.');
        }

        try {
            Http::sink($path)
              ->get($this->payload_value)
              ->throw();
        } catch (\Throwable $exception) {
            $this->deleteTempFile($path);

            throw $exception;
        }

        return $path;
    }

    /**
     * @return void
     */
    protected function deleteTempFile(string $path): void
    {
        if (is_file($path)) {
            unlink($path);
        }
    }

}
