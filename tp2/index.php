<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .box {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            border: none;
            background-color: white;
        }

        .title {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5rem;
            letter-spacing: 0.5px;
        }

        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .field {
            margin-bottom: 20px;
        }

        .label {
            color: #333;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .label::before {
            content: '';
            width: 4px;
            height: 4px;
            background-color: #667eea;
            border-radius: 50%;
            margin-right: 8px;
        }

        .input, .select select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input:focus, .select select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .input::placeholder {
            color: #bbb;
        }

        .select select {
            width: 100%;
            background-color: white;
            cursor: pointer;
            height: 45px;
            padding: 10px 15px;
            font-size: 1rem;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section-title {
            font-size: 1.1rem;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .columns {
            margin-left: -10px;
            margin-right: -10px;
            margin-top: -10px;
        }

        .column {
            padding: 10px;
        }

        .buttons {
            margin-top: 35px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .button {
            border-radius: 8px;
            font-weight: 600;
            padding: 12px 28px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        .button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .button.is-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .button.is-link:hover {
            background: linear-gradient(135deg, #5568d3 0%, #69408f 100%);
        }

        .button.is-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .button.is-warning:hover {
            background: linear-gradient(135deg, #e59d00 0%, #c26c00 100%);
        }

        .button.is-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .button.is-danger:hover {
            background: linear-gradient(135deg, #de3d3d 0%, #ca1d1d 100%);
        }

        .button.is-info {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: white;
        }

        .button.is-info:hover {
            background: linear-gradient(135deg, #00a9c4 0%, #007a99 100%);
        }

        @media (max-width: 768px) {
            .title {
                font-size: 1.8rem;
            }
            
            .buttons {
                flex-direction: column;
            }
            
            .button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-three-fifths">
                    <div class="box form-container">
                        <h1 class="title"><i class="fas fa-user-graduate"></i> Gestion Étudiant</h1>
                        <p class="subtitle">Ajoutez, modifiez ou supprimez des informations étudiant</p>
                        
                        <form action="src/add.php" method="POST">
                            <!-- Section Identification -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-id-card"></i> Identification</div>
                                
                                <div class="field">
                                    <label class="label">Matricule</label>
                                    <div class="control">
                                        <input class="input" type="text" name="matricule" placeholder="Ex: 1256" required>
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="label">Filière</label>
                                    <div class="control">
                                        <div class="select is-fullwidth">
                                            <select name="filiere" required>
                                                <option value="">-- Sélectionner une filière --</option>
                                                <option value="LI1">LI1 (Licence Informatique 1)</option>
                                                <option value="LI2">LI2 (Licence Informatique 2)</option>
                                                <option value="LI3">LI3 (Licence Informatique 3)</option>
                                                <option value="MA1">MA1 (Master Informatique 1)</option>
                                                <option value="MA2">MA2 (Master Informatique 2)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Informations Personnelles -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-user"></i> Informations Personnelles</div>
                                
                                <div class="columns">
                                    <div class="column">
                                        <div class="field">
                                            <label class="label">Nom</label>
                                            <div class="control">
                                                <input class="input" type="text" name="nom" placeholder="Dupont" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="column">
                                        <div class="field">
                                            <label class="label">Prénom</label>
                                            <div class="control">
                                                <input class="input" type="text" name="prenom" placeholder="Jean" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="label">Date de Naissance</label>
                                    <div class="control">
                                        <input class="input" type="date" name="date_naissance">
                                    </div>
                                </div>
                            </div>

                            <!-- Section Coordonnées -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-envelope"></i> Coordonnées</div>
                                
                                <div class="field">
                                    <label class="label">Email</label>
                                    <div class="control">
                                        <input class="input" type="email" name="email" placeholder="jean.dupont@exemple.com">
                                    </div>
                                </div>

                                <div class="field">
                                    <label class="label">Adresse</label>
                                    <div class="control">
                                        <input class="input" type="text" name="adresse" placeholder="4 place Tharradin, 75000 Paris">
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="buttons">
                                <button type="submit" name="action" value="add" class="button is-link">
                                    <span><i class="fas fa-plus"></i> Ajouter</span>
                                </button>
                                <a href="src/update.php" class="button is-warning">
                                    <span><i class="fas fa-edit"></i> Modifier</span>
                                </a> 
                                <a href="src/delete.php" class="button is-danger">
                                    <span><i class="fas fa-trash"></i> Supprimer</span>
                                </a>
                                <a href="src/liste.php" class="button is-info">
                                    <span><i class="fas fa-list"></i> Lister</span>
                                </a>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>