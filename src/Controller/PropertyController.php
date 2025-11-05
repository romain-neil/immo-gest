<?php
namespace App\Controller;

use App\Entity\Apartment;
use App\Entity\Parking;
use App\Entity\Property;
use App\Form\ApartmentType;
use App\Form\ParkingType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/property', name: 'property_')]
class PropertyController extends AController {

	private function getPropertyForm(string $type): string {
		return match($type) {
			'parking' => ParkingType::class,
			'apartment' => ApartmentType::class,
		};
	}

	private function getProperty(int $id): ?Property {
		return $this->em->getRepository(Property::class)->findOneBy(['id' => $id]);
	}

	#[Route('/{id}/show', name: 'show')]
	public function show(int $id): Response {
		$property = $this->getProperty($id);
		$type = $property->getType();

		return $this->render('pages/property' . $type . '/details.html.twig', ['p' => $property]);
	}

	private function getObjType(string $type): Property {
		return match($type) {
			'parking' => new Parking(),
			'apartment' => new Apartment()
		};
	}

	#[Route('/{type}/create', name: 'create')]
	public function create(string $type, Request $request): Response {
		$obj = $this->getObjType($type);

		$form = $this->createForm($this->getPropertyForm($type), $obj);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$this->em->persist($obj);
			$this->em->flush();

			$this->addFlash('success', 'Propriété enregistrée');

			return $this->redirectToRoute('app_home');
		}

		return $this->render('pages/property/new_property.html.twig', ['form' => $form->createView()]);
	}

}
