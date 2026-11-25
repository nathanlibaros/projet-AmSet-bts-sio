<?php

namespace App\Entity;

use App\Repository\SalarieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SalarieRepository::class)]
#[ORM\Table(name: 'salarie')]
#[UniqueEntity(fields: ['email'], message: 'salarie.email_deja_utilise')]
class Salarie
{
    public const CIVILITES = ['Monsieur', 'Madame'];

    /** Lettres (avec accents), espaces, apostrophes et traits d'union. */
    private const MOTIF_TEXTE = "/^[\p{L}][\p{L}\s'\-]*$/u";

    /** Chiffres, avec un + possible au début, et espaces, points ou tirets comme séparateurs. */
    private const MOTIF_TELEPHONE = '/^\+?[0-9][0-9 .\-]{7,19}$/';

    /** Code postal international : lettres et chiffres, espace ou tiret possible. */
    private const MOTIF_CODE_POSTAL = '/^[A-Za-z0-9][A-Za-z0-9 \-]{2,9}$/';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_salarie')]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Length(min: 2, max: 50, minMessage: 'champ.trop_court', maxMessage: 'champ.trop_long')]
    #[Assert\Regex(pattern: self::MOTIF_TEXTE, message: 'champ.lettres_seulement')]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Length(min: 2, max: 50, minMessage: 'champ.trop_court', maxMessage: 'champ.trop_long')]
    #[Assert\Regex(pattern: self::MOTIF_TEXTE, message: 'champ.lettres_seulement')]
    private ?string $prenom = null;

    #[ORM\Column(length: 8)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Choice(choices: self::CIVILITES, message: 'champ.choix_invalide')]
    private ?string $civilite = null;

    #[ORM\Column(length: 150, unique: true)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Email(message: 'champ.email_invalide')]
    #[Assert\Length(max: 150, maxMessage: 'champ.trop_long')]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Regex(pattern: self::MOTIF_TELEPHONE, message: 'champ.telephone_invalide')]
    private ?string $telephone = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(min: 5, max: 150, minMessage: 'champ.trop_court', maxMessage: 'champ.trop_long')]
    private ?string $adresse = null;

    #[ORM\Column(name: 'code_postal', length: 10, nullable: true)]
    #[Assert\Regex(pattern: self::MOTIF_CODE_POSTAL, message: 'champ.code_postal_invalide')]
    private ?string $codePostal = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(min: 2, max: 50, minMessage: 'champ.trop_court', maxMessage: 'champ.trop_long')]
    #[Assert\Regex(pattern: self::MOTIF_TEXTE, message: 'champ.lettres_seulement')]
    private ?string $ville = null;

    #[ORM\ManyToOne(targetEntity: Site::class, inversedBy: 'salaries')]
    #[ORM\JoinColumn(name: 'id_site', referencedColumnName: 'id_site', nullable: false)]
    #[Assert\NotNull(message: 'champ.site_obligatoire')]
    private ?Site $site = null;

    /** @var Collection<int, Competence> */
    #[ORM\ManyToMany(targetEntity: Competence::class, inversedBy: 'salaries')]
    #[ORM\JoinTable(name: 'posseder')]
    #[ORM\JoinColumn(name: 'id_salarie', referencedColumnName: 'id_salarie', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'id_competence', referencedColumnName: 'id_competence', onDelete: 'CASCADE')]
    private Collection $competences;

    public function __construct()
    {
        $this->competences = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getCivilite(): ?string { return $this->civilite; }
    public function setCivilite(string $civilite): static { $this->civilite = $civilite; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): static { $this->telephone = $telephone; return $this; }

    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $adresse): static { $this->adresse = $adresse; return $this; }

    public function getCodePostal(): ?string { return $this->codePostal; }
    public function setCodePostal(?string $codePostal): static { $this->codePostal = $codePostal; return $this; }

    public function getVille(): ?string { return $this->ville; }
    public function setVille(?string $ville): static { $this->ville = $ville; return $this; }

    public function getSite(): ?Site { return $this->site; }
    public function setSite(?Site $site): static { $this->site = $site; return $this; }

    /** @return Collection<int, Competence> */
    public function getCompetences(): Collection { return $this->competences; }

    public function addCompetence(Competence $competence): static
    {
        if (!$this->competences->contains($competence)) {
            $this->competences->add($competence);
        }
        return $this;
    }

    public function removeCompetence(Competence $competence): static
    {
        $this->competences->removeElement($competence);
        return $this;
    }
}
