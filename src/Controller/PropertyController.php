<?php
namespace App\Controller;

use App\Entity\Property;
use App\Service\PropertyService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/property', name: 'property_')]
class PropertyController extends AController {

	private function getProperty(int $id): ?Property {
		return $this->em->getRepository(Property::class)->findOneBy(['id' => $id]);
	}

	#[Route('/{id}/show', name: 'show')]
	public function show(int $id): Response {
		$property = $this->getProperty($id);
		$type = $property->getType();

		return $this->render('pages/property' . $type . '/details.html.twig', ['p' => $property]);
	}

	#[Route('/{type}/create', name: 'create')]
	public function create(string $type, Request $request): Response {
		$obj = PropertyService::getObjectType($type);

		$form = $this->createForm(PropertyService::getForm($type), $obj);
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
