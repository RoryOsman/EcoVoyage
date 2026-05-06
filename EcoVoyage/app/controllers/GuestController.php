<?php

class GuestController
{
    private $toursModel;
    private $usersModel;
    private $locationsModel;
    private $guidesModel;
    private $tourVersionsModel;
    private $addonsModel;

    public function __construct()
    {
        $this->toursModel = ModelFactory::get(Tours::class);
        $this->usersModel = ModelFactory::get(Users::class);
        $this->locationsModel = ModelFactory::get(Locations::class);
        $this->guidesModel = ModelFactory::get(Guides::class);
        $this->tourVersionsModel = ModelFactory::get(TourVersions::class);
        $this->addonsModel = ModelFactory::get(Addons::class);
    }

    public function index()
    {
        $featuredTours = $this->toursModel->getFeatured();
        $toursCount = $this->toursModel->countActive();
        $travelersCount = $this->usersModel->countByRole('traveler');
        $guidesCount = $this->usersModel->countByRole('guide');
        $countriesCount = $this->locationsModel->countDistinctCountries();
        $featuredGuides = $this->guidesModel->getFeatured(2);

        $data = [
            'title' => 'EcoVoyage - Sustainable Travel',
            'featuredTours' => $featuredTours,
            'tours' => $toursCount,
            'travelers' => $travelersCount,
            'guides' => $guidesCount,
            'countries' => $countriesCount,
            'featuredGuides' => $featuredGuides
        ];
        View::load("guest/home", $data);
    }

    public function tours()
    {
        $tours = $this->toursModel->getActiveTours();

        $data = [
            'title' => 'Browse Eco-Tours - EcoVoyage',
            'tours' => $tours
        ];
        View::load("guest/tours", $data);
    }

    public function tour($id)
    {
        $tour = $this->toursModel->getById($id);

        if (!$tour) {
            header('Location: ' . BASE_URL . 'guest/tours');
            exit;
        }

        $versions = $this->tourVersionsModel->getByTourId($id);

        $addons = !empty($versions) ? $this->addonsModel->getByVersionId($versions[0]['tour_version_id']) : [];

        $guide = $this->guidesModel->getById($tour['guide_id']);

        $location = $this->locationsModel->getById($tour['location_id']);

        $ecoLeaves = $this->toursModel->getEcoLeafRating($tour);

        $localCredScore = $this->guidesModel->getLocalCredScore($tour['guide_id'], $tour['country']);

        $data = [
            'title' => $tour['tour_name'] . ' - EcoVoyage',
            'tour' => $tour,
            'versions' => $versions,
            'addons' => $addons,
            'guide' => $guide,
            'location' => $location,
            'ecoLeaves' => $ecoLeaves,
            'localCredScore' => $localCredScore
        ];

        View::load("guest/tour_details", $data);
    }
}