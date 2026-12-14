<?php

class Canal
{
    private $id_canal;
    private $nom;
    private $description;
    private $type_acces;
    private $roles_createurs;
    // issus de jointures / calculs
    private $nb_posts;

    // Remplit l'objet à partir d'une ligne de la base (clé = nom de la colonne)
    public function __construct(array $ligne = [])
    {
        foreach ($ligne as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdCanal()
    {
        return $this->id_canal;
    }

    public function setIdCanal($id_canal): void
    {
        $this->id_canal = $id_canal;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom): void
    {
        $this->nom = $nom;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description): void
    {
        $this->description = $description;
    }

    public function getTypeAcces()
    {
        return $this->type_acces;
    }

    public function setTypeAcces($type_acces): void
    {
        $this->type_acces = $type_acces;
    }

    public function getRolesCreateurs()
    {
        return $this->roles_createurs;
    }

    public function setRolesCreateurs($roles_createurs): void
    {
        $this->roles_createurs = $roles_createurs;
    }

    public function getNbPosts()
    {
        return $this->nb_posts;
    }

    public function setNbPosts($nb_posts): void
    {
        $this->nb_posts = $nb_posts;
    }

    private function dans($liste, $role)
    {
        return in_array($role, explode(',', (string)$liste), true);
    }

    // Lire et répondre : 'tous' ou un rôle de la liste (ex : 'alumni,partenaire')
    public function peutAcceder($role)
    {
        return $this->type_acces === 'tous' || $this->dans($this->type_acces, $role);
    }

    // Créer un sujet : avoir accès + être dans roles_createurs s'il est renseigné
    public function peutCreer($role)
    {
        return $this->peutAcceder($role)
            && (empty($this->roles_createurs) || $this->dans($this->roles_createurs, $role));
    }
}
