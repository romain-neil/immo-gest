<?php
namespace App\Entity;

use App\Repository\PropertyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PropertyRepository::class)]
#[ORM\Table(name: 'property')]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'discr', type: 'string')]
#[ORM\DiscriminatorMap([
	'parking' => 'Parking',
	'apartment' => 'Apartment'
])]
abstract class Property {

	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\Column]
	private ?int $price;

	#[ORM\Column]
	private ?int $surface = null;

	#[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
	private ?\DateTimeInterface $datePurchase = null;

	#[ORM\Column]
	private ?string $location = null;

	#[ORM\Column]
	private ?bool $isNew = false;

	public function getId(): ?int {
		return $this->id;
	}

	public function getDatePurchase(): ?\DateTimeInterface {
		return $this->datePurchase;
	}

	public function setDatePurchase(?\DateTimeInterface $datePurchase): void {
		$this->datePurchase = $datePurchase;
	}

	public function getIsNew(): ?bool {
		return $this->isNew;
	}

	public function setIsNew(?bool $isNew): void {
		$this->isNew = $isNew;
	}

	public function getSurface(): ?int {
		return $this->surface;
	}

	public function setSurface(?int $surface): void {
		$this->surface = $surface;
	}

	public function getLocation(): ?string {
		return $this->location;
	}

	public function setLocation(?string $location): void {
		$this->location = $location;
	}

	public function getPrice(): ?int {
		return $this->price;
	}

	public function setPrice(?int $price): void {
		$this->price = $price;
	}

	abstract function getType(): string;

}
