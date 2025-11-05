<?php
namespace App\Tests\Service;

use App\Entity\Apartment;
use App\Entity\Parking;
use App\Entity\Property;
use App\Form\ApartmentType;
use App\Form\ParkingType;
use App\Service\PropertyService;
use PHPUnit\Framework\TestCase;

class PropertyServiceTest extends TestCase {
    public function testGetFormReturnsCorrectClassForParking(): void {
        $result = PropertyService::getForm('parking');
        $this->assertSame(ParkingType::class, $result);
    }

    public function testGetFormReturnsCorrectClassForApartment(): void {
        $result = PropertyService::getForm('apartment');
        $this->assertSame(ApartmentType::class, $result);
    }

    public function testGetFormThrowsOnUnknownType(): void {
        $this->expectException(\UnhandledMatchError::class);
        PropertyService::getForm('villa');
    }

    public function testGetObjectTypeReturnsParkingInstance(): void {
        $obj = PropertyService::getObjectType('parking');
        $this->assertInstanceOf(Property::class, $obj);
        $this->assertInstanceOf(Parking::class, $obj);
    }

    public function testGetObjectTypeReturnsApartmentInstance(): void {
        $obj = PropertyService::getObjectType('apartment');
        $this->assertInstanceOf(Property::class, $obj);
        $this->assertInstanceOf(Apartment::class, $obj);
    }

    public function testGetObjectTypeThrowsOnUnknownType(): void {
        $this->expectException(\UnhandledMatchError::class);
        PropertyService::getObjectType('villa');
    }
}