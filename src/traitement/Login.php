<?php

require_once __DIR__ . '/../garde.php';
require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../repository/UtilisateurRepository.php';

// nombre d'échecs des 15 dernières minutes ($colonne : 'email' ou 'ip')
function nb_echecs(PDO $bdd, $colonne, $valeur)
{
    $q = $bdd->prepare("SELECT COUNT(*) FROM tentative_connexion
                        WHERE $colonne = ? AND date_tentative > (NOW() - INTERVAL 15 MINUTE)");
    $q->execute([$valeur]);
    return (int)$q->fetchColumn();
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_exiger();
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = 'Veuillez renseigner votre email et votre mot de passe.';
    } else {
        $bdd = (new Bdd())->getConnexionBdd();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        // 5 échecs sur un même email, ou 30 depuis une même adresse IP (le lycée partage une IP) :
        // blocage de 15 minutes
        if (nb_echecs($bdd, 'email', $email) >= 5 || nb_echecs($bdd, 'ip', $ip) >= 30) {
            $erreur = 'Trop de tentatives. Réessayez dans 15 minutes.';
        } else {
            $repo = new UtilisateurRepository();
            $user = $repo->getUtilisateurByEmail($email);

            if (!$user || !password_verify($mdp, $user->getMdpUtilisateur())) {
                $bdd->prepare('INSERT INTO tentative_connexion (email, ip) VALUES (?, ?)')->execute([$email, $ip]);
                $erreur = 'Email ou mot de passe incorrect.';
            } elseif ($user->getStatusValidation() === 'En attente') {
                $erreur = 'Votre inscription est en attente de validation par un gestionnaire.';
            } elseif ($user->getStatusValidation() !== 'Validé') {
                $erreur = 'Votre inscription a été refusée.';
            } else {
                // connexion réussie : on efface les échecs et on change l'identifiant de session
                $bdd->prepare('DELETE FROM tentative_connexion WHERE email = ? OR date_tentative < (NOW() - INTERVAL 1 DAY)')
                    ->execute([$email]);
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user->getIdUtilisateur();
                $_SESSION['user_nom'] = $user->getPrenomUtilisateur() . ' ' . $user->getNomUtilisateur();
                $_SESSION['user_role'] = $user->getTypeProfil();
                $_SESSION['user_email'] = $user->getEmailUtilisateur();
                $_SESSION['derniere_activite'] = time();

                if ($user->getTypeProfil() === 'gestionnaire') {
                    header('Location: ../admin/dashboard.php');
                } else {
                    header('Location: ../../index.php?page=profil');
                }
                exit;
            }
        }
    }
}

header('Location: ../../index.php?page=login&erreur=' . urlencode($erreur));
exit;
