<?php 
include '../View/templates/headerFront.php'; 

if (!$offre) {
    die("Offre non trouvée.");
}
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div style="max-width: 1000px; margin: 0 auto;">
            
            <!-- En-tête -->
            <div style="background: rgba(255, 255, 255, 0.03); border-radius: 15px; padding: 25px; margin-bottom: 30px; border: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <h1 class="section-title" style="margin-bottom: 5px; text-align: left; font-size: 1.8em;">
                            Candidatures pour : <?= htmlspecialchars($offre->titre) ?>
                        </h1>
                        <p style="color: #a0a0a0; margin: 0;">
                            🏢 <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                        </p>
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="index.php?controller=offre&action=details&id=<?= $offre->id ?>" 
                           class="cta-button" 
                           style="background: #666; font-size: 0.9em; padding: 10px 15px;">
                            ← Retour à l'offre
                        </a>
                        <a href="index.php?controller=offre&action=index" 
                           class="cta-button" 
                           style="background: #4a5568; font-size: 0.9em; padding: 10px 15px;">
                            📋 Toutes les offres
                        </a>
                    </div>
                </div>
                
                <!-- Statistiques -->
                <?php
                $total = count($candidatures);
                $en_attente = count(array_filter($candidatures, fn($c) => $c['statut'] === 'En attente'));
                $acceptees = count(array_filter($candidatures, fn($c) => $c['statut'] === 'Acceptée'));
                $refusees = count(array_filter($candidatures, fn($c) => $c['statut'] === 'Refusée'));
                ?>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 20px;">
                    <div style="background: rgba(255, 255, 255, 0.05); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5em; font-weight: bold; color: #00ffcc;"><?= $total ?></div>
                        <div style="font-size: 0.8em; color: #a0a0a0;">Total</div>
                    </div>
                    <div style="background: rgba(255, 193, 7, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5em; font-weight: bold; color: #ffc107;"><?= $en_attente ?></div>
                        <div style="font-size: 0.8em; color: #a0a0a0;">En attente</div>
                    </div>
                    <div style="background: rgba(40, 167, 69, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5em; font-weight: bold; color: #28a745;"><?= $acceptees ?></div>
                        <div style="font-size: 0.8em; color: #a0a0a0;">Acceptées</div>
                    </div>
                    <div style="background: rgba(220, 53, 69, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 1.5em; font-weight: bold; color: #dc3545;"><?= $refusees ?></div>
                        <div style="font-size: 0.8em; color: #a0a0a0;">Refusées</div>
                    </div>
                </div>
            </div>

            <!-- Liste des candidatures -->
            <?php if (empty($candidatures)): ?>
                <div style="text-align: center; padding: 60px 20px; color: #a0a0a0;">
                    <div style="font-size: 4em; margin-bottom: 20px;">📭</div>
                    <h3 style="color: #ffffff; margin-bottom: 15px;">Aucune candidature</h3>
                    <p style="margin-bottom: 25px; font-size: 1.1em;">
                        Aucune candidature n'a été reçue pour cette offre pour le moment.
                    </p>
                    <a href="index.php?controller=offre&action=details&id=<?= $offre->id ?>" class="cta-button">
                        ← Retour à l'offre
                    </a>
                </div>
            <?php else: ?>
                <div class="stats-grid">
                    <?php foreach ($candidatures as $candidature): ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <?php 
                                $initial = strtoupper(substr($candidature['email'], 0, 1));
                                echo $initial; 
                                ?>
                            </div>
                            <div style="flex: 1;">
                                <div class="stat-title" style="font-size: 1em; margin-bottom: 5px; color: #00ffcc;">
                                    <?= htmlspecialchars($candidature['email']) ?>
                                </div>
                                <div class="stat-description" style="color: #cbd5e0; line-height: 1.4; margin-bottom: 8px; font-size: 0.9em;">
                                    <strong>CV :</strong> <?= htmlspecialchars(basename($candidature['cv_path'])) ?>
                                </div>
                                <div class="stat-date" style="color: #718096; font-size: 0.8em; margin-bottom: 8px;">
                                    📅 <?= htmlspecialchars($candidature['date']) ?>
                                </div>
                                <div>
                                    <span style="background: 
                                        <?= $candidature['statut'] == 'Acceptée' ? '#38a169' : 
                                           ($candidature['statut'] == 'Refusée' ? '#e53e3e' : '#d69e2e') ?>; 
                                        color: white; padding: 3px 10px; border-radius: 12px; font-size: 0.8em; font-weight: 600;">
                                        <?= htmlspecialchars($candidature['statut']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 15px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            <a href="<?= htmlspecialchars($candidature['cv_path']) ?>" 
                               target="_blank"
                               class="cta-button" 
                               style="background: var(--accent-light); font-size: 0.8em; padding: 6px 10px;">
                                📄 Voir CV
                            </a>
                            
                            <?php if ($candidature['statut'] === 'En attente'): ?>
                                <a href="index.php?controller=candidature&action=traiter&id=<?= $candidature['id'] ?>&statut=Acceptée" 
                                   class="cta-button" 
                                   style="background: #38a169; font-size: 0.8em; padding: 6px 10px;"
                                   onclick="return confirm('Accepter la candidature de <?= addslashes($candidature['email']) ?> ?')">
                                    ✅ Accepter
                                </a>
                                <a href="index.php?controller=candidature&action=traiter&id=<?= $candidature['id'] ?>&statut=Refusée" 
                                   class="cta-button" 
                                   style="background: #e53e3e; font-size: 0.8em; padding: 6px 10px;"
                                   onclick="return confirm('Refuser la candidature de <?= addslashes($candidature['email']) ?> ?')">
                                    ❌ Refuser
                                </a>
                            <?php endif; ?>
                            
                            <a href="index.php?controller=candidature&action=supprimer&id=<?= $candidature['id'] ?>" 
                               class="cta-button" 
                               style="background: #4a5568; font-size: 0.8em; padding: 6px 10px;"
                               onclick="return confirm('Supprimer la candidature de <?= addslashes($candidature['email']) ?> ?')">
                                🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Actions globales -->
                <div style="text-align: center; margin-top: 30px; padding: 20px; background: rgba(255, 255, 255, 0.03); border-radius: 10px;">
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <a href="index.php?controller=offre&action=details&id=<?= $offre->id ?>" 
                           class="cta-button" 
                           style="background: #666; font-size: 0.9em;">
                            ← Retour à l'offre
                        </a>
                        <a href="index.php?controller=candidature&action=index" 
                           class="cta-button" 
                           style="background: var(--accent); font-size: 0.9em;">
                            👁️ Toutes les candidatures
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../View/templates/footerFront.php'; ?>