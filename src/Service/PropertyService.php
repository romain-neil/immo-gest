<?php
namespace App\Service;

use App\Entity\Apartment;
use App\Entity\Parking;
use App\Entity\Property;
use App\Form\ApartmentType;
use App\Form\ParkingType;

class PropertyService {
	
	public static function getForm(string $type): string {
		return match($type) {
			'parking' => ParkingType::class,
			'apartment' => ApartmentType::class,
		};
	}
	
	public static function getObjectType(string $type): Property {
		return match($type) {
			'parking' => new Parking(),
			'apartment' => new Apartment()
		};
	}
	
}