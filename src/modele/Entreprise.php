<?php

class Entreprise
{
    private $id_entreprise;
    private $nom;
    private $adresse;
    private $code_postal;
    private $ville;
    private $site_web;
    private $secteur_activite;
    private $description;
    // issus de jointures / calculs
    private $nombre_membres;
    private $poste;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdEntreprise()
    {
        return $this->id_entreprise;
    }

    public function setIdEntreprise($id_entreprise): void
    {
        $this->id_entreprise = $id_entreprise;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom): void
    {
        $this->nom = $nom;
    }

    public function getAdresse()
    {
        return $this->adresse;
    }

    public function setAdresse($adresse): void
    {
        $this->adresse = $adresse;
    }

    public function getCodePostal()
    {
        return $this->code_postal;
    }

    public function setCodePostal($code_postal): void
    {
        $this->code_postal = $code_postal;
    }

    public function getVille()
    {
        return $this->ville;
    }

    public function setVille($ville): void
    {
        $this->ville = $ville;
    }

    public function getSiteWeb()
    {
        return $this->site_web;
    }

    public function setSiteWeb($site_web): void
    {
        $this->site_web = $site_web;
    }

    public function getSecteurActivite()
    {
        return $this->secteur_activite;
    }

    public function setSecteurActivite($secteur_activite): void
    {
        $this->secteur_activite = $secteur_activite;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description): void
    {
        $this->description = $description;
    }

    public function getNombreMembres()
    {
        return $this->nombre_membres;
    }

    public function setNombreMembres($nombre_membres): void
    {
        $this->nombre_membres = $nombre_membres;
    }

    public function getPoste()
    {
        return $this->poste;
    }

    public function setPoste($poste): void
    {
        $this->poste = $poste;
    }
}
