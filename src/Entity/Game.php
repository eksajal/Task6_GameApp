<?php
namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game {
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $playerX = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $playerO = null;

    #[ORM\Column(type: 'json')]
    private array $board = [];

    #[ORM\Column(length: 1)]
    private string $turn = 'X';

    #[ORM\Column(length: 20)]
    private string $status = 'waiting';

    public function getId(): ?int { return $this->id; }
    public function getPlayerX(): ?string { return $this->playerX; }
    public function setPlayerX(string $p): self { $this->playerX = $p; return $this; }
    public function getPlayerO(): ?string { return $this->playerO; }
    public function setPlayerO(?string $p): self { $this->playerO = $p; return $this; }
    public function getBoard(): array { return $this->board; }
    public function setBoard(array $b): self { $this->board = $b; return $this; }
    public function getTurn(): string { return $this->turn; }
    public function setTurn(string $t): self { $this->turn = $t; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $s): self { $this->status = $s; return $this; }
}