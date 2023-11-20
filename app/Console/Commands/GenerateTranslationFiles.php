<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Language;
class GenerateTranslationFiles extends Command
{
    protected $signature = 'translations:generate';
    protected $description = 'Generate translation files from the database';

    public function handle()
    {
        $translations = Language::all();

        foreach ($translations as $translation) {
            $locale = $translation->lang;
            $translationsArray = json_decode($translation->translations, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error("Invalid JSON in translations for locale {$locale}");
                continue;
            }

            $directoryPath = base_path("lang/{$locale}");
            $path = "{$directoryPath}/messages.php";

            // Create the PHP file content with the translations array
            $fileContent = "<?php\n\nreturn " . var_export($translationsArray, true) . ";\n";

            // Ensure the directory exists
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            // Write the PHP file
            file_put_contents($path, $fileContent);

            $this->info("Generated translation file for locale: {$locale}");
        }

        $this->info('All translation files have been generated.');
    }
}
