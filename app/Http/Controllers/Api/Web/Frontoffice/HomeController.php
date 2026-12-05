<?php
namespace App\Http\Controllers\Api\Web\Frontoffice;

use App\Http\Controllers\Api\BaseController;
use App\Models\Publication;

class HomeController extends BaseController
{
    public function home()
    {
        if (!Publication::where('status', 'publish')->exists()) {
            return view('errors.HomePageControlEmpty');
        }

        $alaUne = Publication::where('status', 'publish')
            ->with([
                'author',
                'user',
                'publicationType',
                'categories',
                'tags',
                'coverMedia',
                'mediaFiles',
            ])
            ->latest('published_at')
            ->take(17)
            ->get();

        $heroPublications = $alaUne->take(6);
        $sidePublications = $alaUne->slice(6, 4);
        $latestPublications = $alaUne->slice(10, 6);

        return view('welcome', compact(
            'alaUne',
            'heroPublications',
            'sidePublications',
            'latestPublications'
        ));
    }


    private function getCategoryPublications(int $categoryId)
    {
        return Publication::query()
            ->where('status', 'publish')
            ->where('publication_type_id', 1)
            ->whereHas('categories', function ($query) use ($categoryId) {
                $query->where('categories.id', $categoryId);
            })
            ->with([
                'author',
                'coverMedia',
            ])
            ->latest('published_at')
            ->take(12)
            ->get();
    }

    public function togoPolitiqueRequestData()
    {
        $data = $this->getCategoryPublications(27);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication de Togo Politique trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications de Togo Politique récupérées.');
    }

    public function economieRequestData()
    {
        $data = $this->getCategoryPublications(12);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication économique trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications économiques récupérées.');
    }

    public function aNePasManquerRequestData()
    {
        $data = $this->getCategoryPublications(1);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication À ne pas manquer trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications À ne pas manquer récupérées.');
    }

    public function internationalRequestData()
    {
        $data = $this->getCategoryPublications(20);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication internationale trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications internationales récupérées.');
    }

    public function afriqueRequestData()
    {
        $data = $this->getCategoryPublications(3);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication sur l’Afrique trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications sur l’Afrique récupérées.');
    }

    public function importantRequestData()
    {
        $data = $this->getCategoryPublications(19);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication importante trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications importantes récupérées.');
    }

    public function societeRequestData()
    {
        $data = $this->getCategoryPublications(30);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication de société trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications de société récupérées.');
    }

    public function sportRequestData()
    {
        $data = $this->getCategoryPublications(31);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication sportive trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications sportives récupérées.');
    }

    public function cultureRequestData()
    {
        $data = $this->getCategoryPublications(9);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication culturelle trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications culturelles récupérées.');
    }

    public function necrologieRequestData()
    {
        $data = $this->getCategoryPublications(25);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication nécrologique trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications nécrologiques récupérées.');
    }

    public function opinionRequestData()
    {
        $data = $this->getCategoryPublications(26);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication d’opinion trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications d’opinion récupérées.');
    }

    public function faitsDiversRequestData()
    {
        $data = $this->getCategoryPublications(15);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication de faits divers trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications de faits divers récupérées.');
    }

    public function educationRequestData()
    {
        $data = $this->getCategoryPublications(14);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication éducative trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications éducatives récupérées.');
    }

    public function chroniqueRequestData()
    {
        $data = $this->getCategoryPublications(5);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune chronique trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Chroniques récupérées.');
    }

    public function conseilDesMinistresRequestData()
    {
        $data = $this->getCategoryPublications(7);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication du Conseil des ministres trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications du Conseil des ministres récupérées.');
    }

    public function mediaRequestData()
    {
        $data = $this->getCategoryPublications(23);

        if ($data->isEmpty()) {
            return $this->sendError('Aucune publication média trouvée.', [], 404);
        }

        return $this->sendResponse($data, 'Publications média récupérées.');
    }
}
