<?php

class Reponse
{
    private $id_reponse;
    private $id_post;
    private $id_utilisateur;
    private $contenu;
    private $date_publication;
    // issus de jointures / calculs
    private $auteur;
    private $type_profil;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdReponse()
    {
        return $this->id_reponse;
    }

    public function setIdReponse($id_reponse): void
    {
        $this->id_reponse = $id_reponse;
    }

    public function getIdPost()
    {
        return $this->id_post;
    }

    public function setIdPost($id_post): void
    {
        $this->id_post = $id_post;
    }

    public function getIdUtilisateur()
    {
        return $this->id_utilisateur;
    }

    public function setIdUtilisateur($id_utilisateur): void
    {
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function setContenu($contenu): void
    {
        $this->contenu = $contenu;
    }

    public function getDatePublication()
    {
        return $this->date_publication;
    }

    public function setDatePublication($date_publication): void
    {
        $this->date_publication = $date_publication;
    }

    public function getAuteur()
    {
        return $this->auteur;
    }

    public function setAuteur($auteur): void
    {
        $this->auteur = $auteur;
    }

    public function getTypeProfil()
    {
        return $this->type_profil;
    }

    public function setTypeProfil($type_profil): void
    {
        $this->type_profil = $type_profil;
    }
}
