<?php
namespace App\Controller;

use App\Entity\Property;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'app_')]
class HomeController extends AbstractController {

	private EntityManagerInterface $em;

	public function __construct(EntityManagerInterface $em) {
		$this->em = $em;
	}

	#[Route('/', name: 'home')]
	public function index(): Response {
		$properties = $this->em->getRepository(Property::class)->findAll();
		//$properties = [];


		return $this->render('pages/home.html.twig', ['props' => $properties]);
	}

}
