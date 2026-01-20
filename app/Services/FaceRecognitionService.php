<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
//use App\Models\Log;

class FaceRecognitionService
{
    /**
     * Appelle le service Flask pour vérifier deux images.
     * @param string $capturedPath chemin absolu vers image capturée (storage path)
     * @param string $referencePath chemin absolu vers image de référence
     * @return array|null
     */
    public static function verifyFace(string $capturedPath, string $referencePath): ?array
    {
        $flaskUrl = config('services.flask.url'); // définir FLASK url dans config/services.php ou .env

        try {
            $response = Http::attach(
                'captured', file_get_contents($capturedPath), 'captured.jpg'
            )->attach(
                'reference', file_get_contents($referencePath), 'reference.jpg'
            )->post($flaskUrl . '/verify');

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (RequestException $e) {
            // journalisation
            \Log::error('FaceRecognitionService error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Batch verify (optionnel) : envoyer captured et plusieurs references
     */
    public static function batchVerify(string $capturedPath, array $referencePaths): ?array
    {
        $flaskUrl = config('services.flask.url');

        try {
            $req = Http::attach('captured', file_get_contents($capturedPath), 'captured.jpg');
            foreach ($referencePaths as $i => $ref) {
                $req = $req->attach('references[]', file_get_contents($ref), "ref_{$i}.jpg");
            }
            $response = $req->post($flaskUrl . '/batch-verify');
            return $response->successful() ? $response->json() : null;
        } catch (RequestException $e) {
            \Log::error('FaceRecognitionService batch error: ' . $e->getMessage());
            return null;
        }
    }
}
