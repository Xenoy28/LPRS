<?php

class Post
{
    private $id_post;
    private $id_canal;
    private $id_utilisateur;
    private $titre;
    private $contenu;
    private $date_publication;
    // issus de jointures / calculs
    private $auteur;
    private $type_profil;
    private $nb_reponses;
    private $canal_nom;
    private $type_acces;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdPost()
    {
        return $this->id_post;
    }

    public function setIdPost($id_post): void
    {
        $this->id_post = $id_post;
    }

    public function getIdCanal()
    {
        return $this->id_canal;
    }

    public function setIdCanal($id_canal): void
    {
        $this->id_canal = $id_canal;
    }

    public function getIdUtilisateur()
    {
        return $this->id_utilisateur;
    }

    public function setIdUtilisateur($id_utilisateur): void
    {
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($titre): void
    {
        $this->titre = $titre;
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

    public function getNbReponses()
    {
        return $this->nb_reponses;
    }

    public function setNbReponses($nb_reponses): void
    {
        $this->nb_reponses = $nb_reponses;
    }

    public function getCanalNom()
    {
        return $this->canal_nom;
    }

    public function setCanalNom($canal_nom): void
    {
        $this->canal_nom = $canal_nom;
    }

    public function getTypeAcces()
    {
        return $this->type_acces;
    }

    public function setTypeAcces($type_acces): void
    {
        $this->type_acces = $type_acces;
    }
}
