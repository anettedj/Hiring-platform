<?php
session_start();
include 'db.php';
include 'functions.php';
include 'header.php';
?>

<div class="avantages">
    <h2>Pourquoi choisir notre plateforme ?</h2>
    <div class="avantage-cards">
        <div class="card">
            <img src="uploads/fond4.jpg" alt="Avantage 1" style="width:100%; border-radius: 8px;">
            <h3>Pour les recruteurs</h3>
            <p>Publiez facilement vos offres d'emploi et trouvez les candidats idéaux.</p>
        </div>
        <div class="card">
            <img src="uploads/fond3.jpg" alt="Avantage 2" style="width:100%; border-radius: 8px;">
            <h3>Pour les candidats</h3>
            <p>Recherchez des offres dans votre secteur et postulez rapidement en ligne.</p>
        </div>
        <div class="card">
            <img src="uploads/fond2.jpg" alt="Avantage 3" style="width:100%; border-radius: 8px;">
            <h3>Simplicité & efficacité</h3>
            <p>Une interface simple, rapide et intuitive pour tous vos besoins.</p>
        </div>
    </div>
</div>

<div class="fonctionnement">
    <h3>Comment ça marche ?</h3>
    <div class="etapes">
        <div class="etape">
            <h4>1. Créez un compte</h4>
            <p>Inscrivez-vous comme candidat ou recruteur selon votre besoin.</p>
        </div>
        <div class="etape">
            <h4>2. Recherchez ou publiez</h4>
            <p>Les recruteurs publient des offres et les candidats postulent en ligne.</p>
        </div>
        <div class="etape">
            <h4>3. Connectez les talents</h4>
            <p>Les recruteurs examinent les CVs et planifient les entretiens.</p>
        </div>
    </div>
</div>

<div class="temoignages">
    <h3>Ce qu’ils pensent de nous</h3>
    <div class="avis">
        <div class="avis-item">
            "Grâce à cette plateforme, j’ai trouvé mon job de rêve en quelques jours !"
            <span>- Fatou, développeuse</span>
        </div>
        <div class="avis-item">
            "Un outil efficace pour trouver les bons profils sans perdre de temps."
            <span>- Monsieur Diop, recruteur</span>
        </div>
    </div>
</div>

<div class="footer-promo">
    <h2 class="commencer">Prêt à commencer ?</h2>
    <p><a href="inscription.php" class="cta-btn">Créer un compte</a></p>
</div>

<?php include 'footer.php'; ?>