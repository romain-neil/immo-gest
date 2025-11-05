<?php
namespace App\Entity;

use App\Repository\ParkingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParkingRepository::class)]
class Parking extends Property {

	#[ORM\Column]
	private ?bool $has_walls = null;

	#[ORM\Column]
	private ?bool $is_enclosed = null;

	#[ORM\Column]
	private ?bool $is_underground = null;

	#[ORM\Column(nullable: true)]
	private ?int $level = null;

	public function getHasWalls(): ?bool {
		return $this->has_walls;
	}

	public function setHasWalls(?bool $has_walls): void {
		$this->has_walls = $has_walls;
	}

	public function getIsEnclosed(): ?bool {
		return $this->is_enclosed;
	}

	public function setIsEnclosed(?bool $is_enclosed): void {
		$this->is_enclosed = $is_enclosed;
	}

	public function getIsUnderground(): ?bool {
		return $this->is_underground;
	}

	public function setIsUnderground(?bool $is_underground): void {
		$this->is_underground = $is_underground;
	}

	public function getLevel(): ?int {
		return $this->level;
	}

	public function setLevel(?int $level): void {
		$this->level = $level;
	}

	public function getType(): string {
		return 'parking';
	}

}
