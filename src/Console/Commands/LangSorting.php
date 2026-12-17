<?php

namespace Webkul\PreOrder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LangSorting extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'pre-order:lang-sort {locale?}';

    /**
     * The console command description.
     */
    protected $description = 'Sort the PreOrder lang files.';

    /**
     * Handle the console command.
     */
    public function handle()
    {
        $locale = $this->argument('locale');

        $basePath = base_path('packages/Webkul/PreOrder/src/Resources/lang');

        if (! file_exists($basePath)) {
            $this->error('Module lang path not found!');

            return;
        }

        $directories = $locale
            ? [$basePath.'/'.$locale]
            : File::directories($basePath);

        foreach ($directories as $path) {
            $this->info("Processing: {$path}");

            $files = File::allFiles($path);

            foreach ($files as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $filePath = $file->getRealPath();

                $this->info("Processing file: {$filePath}");

                $data = include $filePath;

                if (! is_array($data)) {
                    $this->warn("Skipped (not array): {$filePath}");

                    continue;
                }

                $sorted = $this->sortRecursive($data);

                $content = "<?php\n\nreturn ".$this->formatArray($sorted).";\n";

                File::put($filePath, $content);

                $this->info("✔ Updated: {$file->getFilename()}");
            }
        }

        $this->info('✅ PreOrder lang files sorted!');
    }

    /**
     * Scalars first, arrays later
     */
    private function sortRecursive(array $array): array
    {
        $scalars = [];
        $arrays = [];

        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $arrays[$key] = $this->sortRecursive($value);
            } else {
                $scalars[$key] = $value;
            }
        }

        ksort($scalars);
        ksort($arrays);

        return array_merge($scalars, $arrays);
    }

    /**
     * Formatter with exact spacing rules
     */
    private function formatArray(array $array, int $indent = 1): string
    {
        $spaces = str_repeat('    ', $indent);
        $output = "[\n";

        $keys = array_keys($array);
        $count = count($keys);

        foreach ($keys as $index => $key) {
            $value = $array[$key];
            $formattedKey = is_string($key) ? "'{$key}'" : $key;

            $isCurrentArray = is_array($value);
            $hasNext = $index + 1 < $count;

            $isNextArray = false;
            if ($hasNext) {
                $nextValue = $array[$keys[$index + 1]];
                $isNextArray = is_array($nextValue);
            }

            if ($isCurrentArray) {
                $output .= "{$spaces}{$formattedKey} => "
                    .$this->formatArray($value, $indent + 1)
                    .",\n";

                if ($hasNext) {
                    $output .= "\n";
                }
            } else {
                /**
                 * Only a backslash and a single quote need escaping inside a single quoted
                 * PHP string. addslashes() would also escape double quotes, and since the
                 * file is re-read and rewritten on every run, that escaping accumulated a
                 * backslash each time and broke the anchors inside the mail strings.
                 */
                $formattedValue = is_string($value)
                    ? "'".str_replace(['\\', "'"], ['\\\\', "\\'"], $value)."'"
                    : var_export($value, true);

                $output .= "{$spaces}{$formattedKey} => {$formattedValue},\n";

                if ($isNextArray) {
                    $output .= "\n";
                }
            }
        }

        $output .= str_repeat('    ', $indent - 1).']';

        return $output;
    }
}
