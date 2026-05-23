<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">PRINCIPAL</div>
                <a class="nav-link" href="index.php?page=accuielle">Tableau de bord</a>

                <div class="sb-sidenav-menu-heading">ACADEMIQUE</div>
                
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseNiveaux">Niveaux et Classes</a>
                <div class="collapse" id="collapseNiveaux" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="index.php?page=niveaux">Liste niveaux</a>
                        <a class="nav-link" href="index.php?page=classes">Liste classes</a>
                        <a class="nav-link" href="index.php?page=ajouter_niveau">Ajouter niveau</a>
                        <a class="nav-link" href="index.php?page=ajouter_classe">Ajouter classe</a>
                    </nav>
                </div>

                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseEtudiants">Etudiants</a>
                <div class="collapse" id="collapseEtudiants" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="index.php?page=etudiants">Liste etudiants</a>
                        <a class="nav-link" href="index.php?page=inscrire_etudiant">Inscrire etudiant</a>
                        <a class="nav-link" href="index.php?page=meilleurs_etudiants">Meilleurs etudiants</a>
                    </nav>
                </div>

                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseModules">Modules</a>
                <div class="collapse" id="collapseModules" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="index.php?page=modules">Liste modules</a>
                        <a class="nav-link" href="index.php?page=ajouter_module">Ajouter module</a>
                        <a class="nav-link" href="index.php?page=affecter_module">Affecter module</a>
                    </nav>
                </div>

                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseEvaluations">Evaluations</a>
                <div class="collapse" id="collapseEvaluations" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="index.php?page=evaluations">Liste evaluations</a>
                        <a class="nav-link" href="index.php?page=ajouter_evaluation">Ajouter evaluation</a>
                        <a class="nav-link" href="index.php?page=gerer_notes">Gerer notes</a>
                    </nav>
                </div>

                <div class="sb-sidenav-menu-heading">RESULTATS</div>
                <a class="nav-link" href="index.php?page=bulletins">Bulletins</a>
                <a class="nav-link" href="index.php?page=statistiques">Statistiques</a>
                <a class="nav-link" href="index.php?page=deliberation">Deliberation</a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Connecte en tant que:</div>
            Administrateur
        </div>
    </nav>
</div>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">