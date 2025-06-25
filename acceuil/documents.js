document.addEventListener("DOMContentLoaded", () => {
  // Éléments DOM
  const documentsGrid = document.getElementById("documentsGrid");
  const addDocumentBtn = document.getElementById("addDocumentBtn");
  const addDocumentModal = document.getElementById("addDocumentModal");
  const editDocumentModal = document.getElementById("editDocumentModal");
  const previewDocumentModal = document.getElementById("previewDocumentModal");
  const categoryFilter = document.getElementById("categoryFilter");
  const searchInput = document.getElementById("searchInput");

  // Charger les documents au démarrage
  loadDocuments();

  // Event listeners
  addDocumentBtn.addEventListener("click", () => {
    addDocumentModal.classList.remove("hidden");
  });

  // Fonction pour fermer les modals
  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add("hidden");
      // Réinitialiser les formulaires si nécessaire
      const forms = modal.querySelectorAll("form");
      forms.forEach(form => form.reset());
    }
  }

  // Fermer les modals avec délégation d'événements
  document.addEventListener("click", (e) => {
    if (e.target.classList.contains("close-modal")) {
      const modal = e.target.closest(".modal-overlay");
      if (modal) {
        modal.classList.add("hidden");
        // Réinitialiser les formulaires
        const forms = modal.querySelectorAll("form");
        forms.forEach(form => form.reset());
      }
    }

    // Fermer modal en cliquant sur l'overlay
    if (e.target.classList.contains("modal-overlay")) {
      e.target.classList.add("hidden");
      // Réinitialiser les formulaires
      const forms = e.target.querySelectorAll("form");
      forms.forEach(form => form.reset());
    }
  });

  // Filtres et recherche
  categoryFilter.addEventListener("change", loadDocuments);
  searchInput.addEventListener("input", debounce(loadDocuments, 300));

  // Formulaires - Ajouter les événements directement sans clonage
  const addForm = document.getElementById("addDocumentForm");
  const editForm = document.getElementById("editDocumentForm");

  // Supprimer les anciens événements s'ils existent
  addForm.removeEventListener("submit", handleAddDocument);
  editForm.removeEventListener("submit", handleEditDocument);

  // Ajouter les nouveaux événements
  addForm.addEventListener("submit", handleAddDocument);
  editForm.addEventListener("submit", handleEditDocument);

  // Fermer les modals avec la touche Échap
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      const openModals = document.querySelectorAll(".modal-overlay:not(.hidden)");
      openModals.forEach(modal => {
        modal.classList.add("hidden");
        // Réinitialiser les formulaires
        const forms = modal.querySelectorAll("form");
        forms.forEach(form => form.reset());
      });
    }
  });

  // Fonction pour charger les documents
  function loadDocuments() {
    const categorie = categoryFilter.value;
    const search = searchInput.value;

    console.log('Chargement des documents...', { categorie, search });

    const params = new URLSearchParams({
      action: 'list',
      categorie: categorie,
      search: search
    });

    fetch(`documents_api.php?${params}`)
      .then(res => res.json())
      .then(data => {
        console.log('Documents reçus:', data);
        if (data.success) {
          console.log('Nombre de documents:', data.documents.length);
          displayDocuments(data.documents);
        } else {
          console.error('Erreur:', data.message);
          displayDocuments([]);
        }
      })
      .catch(err => {
        console.error('Erreur réseau:', err);
        displayDocuments([]);
      });
  }

  // Fonction pour afficher les documents
  function displayDocuments(documents) {
    if (documents.length === 0) {
      documentsGrid.innerHTML = `
        <div class="no-documents">
          <p>Aucun document trouvé</p>
        </div>
      `;
      return;
    }

    documentsGrid.innerHTML = documents.map(doc => `
      <div class="document-card" data-id="${doc.id}">
        <div class="document-info">
          <h3 class="document-title">${doc.titre}</h3>
          <div class="document-meta">
            <span class="document-category">${getCategoryLabel(doc.categorie)}</span>
            <span class="document-type">${doc.type.toUpperCase()}</span>
          </div>
          <p class="document-description">${doc.description || 'Aucune description'}</p>
          <div class="document-size">${formatFileSize(doc.taille_fichier)}</div>
        </div>
        <div class="document-actions">
          <button class="action-btn preview-btn" data-id="${doc.id}" title="Aperçu">
            <img src="../assets/img/search.png" alt="Aperçu" class="btn-icon">
          </button>
          <button class="action-btn edit-btn" data-id="${doc.id}" title="Modifier">
            <img src="../assets/img/edit.png" alt="Modifier" class="btn-icon">
          </button>
          <button class="action-btn delete-btn" data-id="${doc.id}" title="Supprimer">
            <img src="../assets/img/delete.png" alt="Supprimer" class="btn-icon">
          </button>
          <button class="action-btn download-btn" data-id="${doc.id}" title="Télécharger">
            <img src="../assets/img/download.png" alt="Télécharger" class="btn-icon">
          </button>
        </div>
      </div>
    `).join('');

    // Ajouter les event listeners aux boutons d'action
    addActionListeners();
  }

  // Ajouter les event listeners aux boutons d'action
  function addActionListeners() {
    // Boutons aperçu
    document.querySelectorAll('.preview-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        previewDocument(btn.dataset.id);
      });
    });

    // Boutons modifier
    document.querySelectorAll('.edit-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        editDocument(btn.dataset.id);
      });
    });

    // Boutons supprimer
    document.querySelectorAll('.delete-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        deleteDocument(btn.dataset.id);
      });
    });

    // Boutons télécharger
    document.querySelectorAll('.download-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        downloadDocument(btn.dataset.id);
      });
    });

    // Clic sur la carte pour aperçu
    document.querySelectorAll('.document-card').forEach(card => {
      card.addEventListener('click', () => {
        previewDocument(card.dataset.id);
      });
    });
  }

  // Fonctions utilitaires

  function getCategoryLabel(categorie) {
    const labels = {
      recrutement: 'Recrutement',
      formation: 'Formation',
      paie: 'Paie',
      teletravail: 'Télétravail',
      procedures: 'Procédures',
      autre: 'Autre'
    };
    return labels[categorie] || categorie;
  }



  function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  }

  function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  }

  // Variable pour empêcher les soumissions multiples
  let isSubmitting = false;
  let lastSubmissionTime = 0;

  // Gestionnaire d'ajout de document
  function handleAddDocument(e) {
    e.preventDefault();
    e.stopPropagation();

    // Log des données du formulaire
    const form = e.target;
    const titre = form.querySelector('[name="titre"]').value.trim();
    const categorie = form.querySelector('[name="categorie"]').value;
    const type = form.querySelector('[name="type"]').value;
    const fichier = form.querySelector('[name="fichier"]').files[0];

    console.log('Données du formulaire:', { titre, categorie, type, fichier: fichier ? fichier.name : 'aucun' });

    const currentTime = Date.now();

    // Empêcher les soumissions multiples avec un délai minimum de 2 secondes
    if (isSubmitting || (currentTime - lastSubmissionTime) < 2000) {
      console.log('Soumission déjà en cours ou trop rapide, ignorée');
      return false;
    }

    isSubmitting = true;
    lastSubmissionTime = currentTime;

    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Ajout en cours...';
    submitBtn.disabled = true;

    // Désactiver tout le formulaire
    const formElements = e.target.querySelectorAll('input, select, textarea, button');
    formElements.forEach(element => element.disabled = true);

    const formData = new FormData(e.target);
    formData.append('action', 'add');
    formData.append('timestamp', currentTime); // Ajouter un timestamp unique

    // Log pour débogage
    console.log('Envoi du document...', currentTime);
    console.log('Données du formulaire:');
    for (let [key, value] of formData.entries()) {
      console.log(`${key}: ${value}`);
    }

    fetch('documents_api.php', {
      method: 'POST',
      body: formData
    })
    .then(res => {
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      return res.json();
    })
    .then(data => {
      console.log('Réponse de l\'API:', data);
      if (data.success) {
        addDocumentModal.classList.add('hidden');
        e.target.reset();
        console.log('Rechargement des documents...');
        // Attendre un peu avant de recharger pour éviter les conflits
        setTimeout(() => {
          loadDocuments();
        }, 500);
        showNotification('Document ajouté avec succès', 'success');
      } else {
        console.error('Erreur API:', data.message);
        showNotification('Erreur: ' + data.message, 'error');
      }
    })
    .catch(err => {
      console.error('Erreur réseau:', err);
      showNotification('Erreur lors de l\'ajout du document', 'error');
    })
    .finally(() => {
      // Réactiver le formulaire après un délai
      setTimeout(() => {
        isSubmitting = false;
        submitBtn.textContent = originalText;
        formElements.forEach(element => element.disabled = false);
      }, 1000);
    });

    return false;
  }

  // Variable pour empêcher les soumissions multiples de modification
  let isEditSubmitting = false;

  // Gestionnaire de modification de document
  function handleEditDocument(e) {
    e.preventDefault();

    // Empêcher les soumissions multiples
    if (isEditSubmitting) {
      console.log('Modification déjà en cours, ignorée');
      return;
    }

    isEditSubmitting = true;
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Modification en cours...';
    submitBtn.disabled = true;

    const formData = new FormData(e.target);
    formData.append('action', 'edit');

    fetch('documents_api.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        editDocumentModal.classList.add('hidden');
        loadDocuments();
        showNotification('Document modifié avec succès', 'success');
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(err => {
      console.error('Erreur:', err);
      showNotification('Erreur lors de la modification du document', 'error');
    })
    .finally(() => {
      // Réactiver le bouton et réinitialiser l'état
      isEditSubmitting = false;
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
    });
  }

  // Fonction pour modifier un document
  function editDocument(id) {
    fetch(`documents_api.php?action=get&id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const doc = data.document;
          document.getElementById('edit-id').value = doc.id;
          document.getElementById('edit-titre').value = doc.titre;
          document.getElementById('edit-categorie').value = doc.categorie;
          document.getElementById('edit-type').value = doc.type;
          document.getElementById('edit-description').value = doc.description;
          editDocumentModal.classList.remove('hidden');
        } else {
          showNotification(data.message, 'error');
        }
      })
      .catch(err => {
        console.error('Erreur:', err);
        showNotification('Erreur lors du chargement du document', 'error');
      });
  }

  // Fonction pour supprimer un document
  function deleteDocument(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
      return;
    }

    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);

    fetch('documents_api.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        loadDocuments();
        showNotification('Document supprimé avec succès', 'success');
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(err => {
      console.error('Erreur:', err);
      showNotification('Erreur lors de la suppression du document', 'error');
    });
  }

  // Fonction pour télécharger un document
  function downloadDocument(id) {
    window.open(`download_document.php?id=${id}`, '_blank');
  }

  // Fonction pour prévisualiser un document
  function previewDocument(id) {
    fetch(`documents_api.php?action=get&id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const doc = data.document;
          showPreview(doc);
        } else {
          showNotification(data.message, 'error');
        }
      })
      .catch(err => {
        console.error('Erreur:', err);
        showNotification('Erreur lors du chargement de l\'aperçu', 'error');
      });
  }

  // Fonction pour afficher l'aperçu
  function showPreview(doc) {
    document.getElementById('preview-title').textContent = doc.titre;

    const previewContent = document.getElementById('preview-content');
    previewContent.innerHTML = `
      <div class="preview-info">
        <h3>${doc.titre}</h3>
        <div class="preview-meta">
          <p><strong>Catégorie:</strong> ${getCategoryLabel(doc.categorie)}</p>
          <p><strong>Type:</strong> ${doc.type.toUpperCase()}</p>
          <p><strong>Taille:</strong> ${formatFileSize(doc.taille_fichier)}</p>
          <p><strong>Nom du fichier:</strong> ${doc.nom_fichier}</p>
        </div>
        <div class="preview-description">
          <h4>Description:</h4>
          <p>${doc.description || 'Aucune description disponible'}</p>
        </div>
      </div>
    `;

    document.getElementById('downloadBtn').onclick = () => downloadDocument(doc.id);
    previewDocumentModal.classList.remove('hidden');
  }

  // Fonction pour afficher les notifications
  function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
      notification.classList.add('show');
    }, 100);

    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => {
        document.body.removeChild(notification);
      }, 300);
    }, 3000);
  }
});
