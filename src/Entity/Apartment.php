<?php
namespace App\Entity;

use App\Repository\ApartmentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ApartmentRepository::class)]
class Apartment extends Property {

	#[ORM\Column]
	private ?int $floor = null;

	#[ORM\Column(nullable: true)]
	private ?bool $has_multiple_floors = null;

	#[ORM\Column]
	private ?int $pieces = null;

	/**
	 * @var string|null Lettre du diagnostique de performance énergétique (A, B, C, D, E, F ou G)
	 */
	#[ORM\Column(length: 1, nullable: true)]
	private ?string $dpe = null;

	public function getFloor(): ?int {
		return $this->floor;
	}

	public function setFloor(?int $floor): void {
		$this->floor = $floor;
	}

	public function getHasMultipleFloors(): ?bool {
		return $this->has_multiple_floors;
	}

	public function setHasMultipleFloors(?bool $has_multiple_floors): void {
		$this->has_multiple_floors = $has_multiple_floors;
	}

	public function getDpe(): ?string {
		return $this->dpe;
	}

	public function setDpe(?string $dpe): static {
		$this->dpe = $dpe;

		return $this;
	}

	public function getPieces(): ?int {
		return $this->pieces;
	}

	public function setPieces(?int $pieces): void {
		$this->pieces = $pieces;
	}

	public function getType(): string {
		return 'apartment';
	}

}
