<?php

class Offre
{
    private $id_offre;
    private $id_entreprise;
    private $id_auteur;
    private $titre;
    private $description;
    private $missions;
    private $type_offre;
    private $salaire;
    private $lieu;
    private $date_publication;
    private $date_expiration;
    private $etat;
    private $profil_cible;
    // issus de jointures / calculs
    private $entreprise_nom;
    private $auteur_nom;
    private $auteur_prenom;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdOffre()
    {
        return $this->id_offre;
    }

    public function setIdOffre($id_offre): void
    {
        $this->id_offre = $id_offre;
    }

    public function getIdEntreprise()
    {
        return $this->id_entreprise;
    }

    public function setIdEntreprise($id_entreprise): void
    {
        $this->id_entreprise = $id_entreprise;
    }

    public function getIdAuteur()
    {
        return $this->id_auteur;
    }

    public function setIdAuteur($id_auteur): void
    {
        $this->id_auteur = $id_auteur;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($titre): void
    {
        $this->titre = $titre;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description): void
    {
        $this->description = $description;
    }

    public function getMissions()
    {
        return $this->missions;
    }

    public function setMissions($missions): void
    {
        $this->missions = $missions;
    }

    public function getTypeOffre()
    {
        return $this->type_offre;
    }

    public function setTypeOffre($type_offre): void
    {
        $this->type_offre = $type_offre;
    }

    public function getSalaire()
    {
        return $this->salaire;
    }

    public function setSalaire($salaire): void
    {
        $this->salaire = $salaire;
    }

    public function getLieu()
    {
        return $this->lieu;
    }

    public function setLieu($lieu): void
    {
        $this->lieu = $lieu;
    }

    public function getDatePublication()
    {
        return $this->date_publication;
    }

    public function setDatePublication($date_publication): void
    {
        $this->date_publication = $date_publication;
    }

    public function getDateExpiration()
    {
        return $this->date_expiration;
    }

    public function setDateExpiration($date_expiration): void
    {
        $this->date_expiration = $date_expiration;
    }

    public function getEtat()
    {
        return $this->etat;
    }

    public function setEtat($etat): void
    {
        $this->etat = $etat;
    }

    public function getProfilCible()
    {
        return $this->profil_cible;
    }

    public function setProfilCible($profil_cible): void
    {
        $this->profil_cible = $profil_cible;
    }

    public function getEntrepriseNom()
    {
        return $this->entreprise_nom;
    }

    public function setEntrepriseNom($entreprise_nom): void
    {
        $this->entreprise_nom = $entreprise_nom;
    }

    public function getAuteurNom()
    {
        return $this->auteur_nom;
    }

    public function setAuteurNom($auteur_nom): void
    {
        $this->auteur_nom = $auteur_nom;
    }

    public function getAuteurPrenom()
    {
        return $this->auteur_prenom;
    }

    public function setAuteurPrenom($auteur_prenom): void
    {
        $this->auteur_prenom = $auteur_prenom;
    }
}
