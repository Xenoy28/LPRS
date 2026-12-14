<?php

class Evenement
{
    private $id_evenement;
    private $titre;
    private $type_evenement;
    private $description;
    private $date_debut;
    private $date_fin;
    private $lieu;
    private $nombre_places;
    private $elements_requis;
    // issus de jointures / calculs
    private $places_prises;
    private $publie;
    private $statut_inscription;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdEvenement()
    {
        return $this->id_evenement;
    }

    public function setIdEvenement($id_evenement): void
    {
        $this->id_evenement = $id_evenement;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($titre): void
    {
        $this->titre = $titre;
    }

    public function getTypeEvenement()
    {
        return $this->type_evenement;
    }

    public function setTypeEvenement($type_evenement): void
    {
        $this->type_evenement = $type_evenement;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description): void
    {
        $this->description = $description;
    }

    public function getDateDebut()
    {
        return $this->date_debut;
    }

    public function setDateDebut($date_debut): void
    {
        $this->date_debut = $date_debut;
    }

    public function getDateFin()
    {
        return $this->date_fin;
    }

    public function setDateFin($date_fin): void
    {
        $this->date_fin = $date_fin;
    }

    public function getLieu()
    {
        return $this->lieu;
    }

    public function setLieu($lieu): void
    {
        $this->lieu = $lieu;
    }

    public function getNombrePlaces()
    {
        return $this->nombre_places;
    }

    public function setNombrePlaces($nombre_places): void
    {
        $this->nombre_places = $nombre_places;
    }

    public function getElementsRequis()
    {
        return $this->elements_requis;
    }

    public function setElementsRequis($elements_requis): void
    {
        $this->elements_requis = $elements_requis;
    }

    public function getPlacesPrises()
    {
        return $this->places_prises;
    }

    public function setPlacesPrises($places_prises): void
    {
        $this->places_prises = $places_prises;
    }

    public function getPublie()
    {
        return $this->publie;
    }

    public function setPublie($publie): void
    {
        $this->publie = $publie;
    }

    public function getStatutInscription()
    {
        return $this->statut_inscription;
    }

    public function setStatutInscription($statut_inscription): void
    {
        $this->statut_inscription = $statut_inscription;
    }
}
