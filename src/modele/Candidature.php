<?php

class Candidature
{
    private $id_candidature;
    private $id_utilisateur;
    private $id_offre;
    private $motivation;
    private $date_candidature;
    private $statut;
    // issus de jointures / calculs
    private $nom;
    private $prenom;
    private $email;
    private $type_profil;
    private $offre_titre;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdCandidature()
    {
        return $this->id_candidature;
    }

    public function setIdCandidature($id_candidature): void
    {
        $this->id_candidature = $id_candidature;
    }

    public function getIdUtilisateur()
    {
        return $this->id_utilisateur;
    }

    public function setIdUtilisateur($id_utilisateur): void
    {
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getIdOffre()
    {
        return $this->id_offre;
    }

    public function setIdOffre($id_offre): void
    {
        $this->id_offre = $id_offre;
    }

    public function getMotivation()
    {
        return $this->motivation;
    }

    public function setMotivation($motivation): void
    {
        $this->motivation = $motivation;
    }

    public function getDateCandidature()
    {
        return $this->date_candidature;
    }

    public function setDateCandidature($date_candidature): void
    {
        $this->date_candidature = $date_candidature;
    }

    public function getStatut()
    {
        return $this->statut;
    }

    public function setStatut($statut): void
    {
        $this->statut = $statut;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function setPrenom($prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email): void
    {
        $this->email = $email;
    }

    public function getTypeProfil()
    {
        return $this->type_profil;
    }

    public function setTypeProfil($type_profil): void
    {
        $this->type_profil = $type_profil;
    }

    public function getOffreTitre()
    {
        return $this->offre_titre;
    }

    public function setOffreTitre($offre_titre): void
    {
        $this->offre_titre = $offre_titre;
    }
}
