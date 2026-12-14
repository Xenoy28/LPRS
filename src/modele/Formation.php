<?php

class Formation
{
    private $id_formation;
    private $nom_formation;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdFormation()
    {
        return $this->id_formation;
    }

    public function setIdFormation($id_formation): void
    {
        $this->id_formation = $id_formation;
    }

    public function getNomFormation()
    {
        return $this->nom_formation;
    }

    public function setNomFormation($nom_formation): void
    {
        $this->nom_formation = $nom_formation;
    }
}
