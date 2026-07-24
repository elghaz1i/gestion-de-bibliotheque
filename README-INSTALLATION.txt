BIBLIOGEST — MISE À JOUR FOOTER + CONTACT
=========================================

1. Fermez VS Code si un fichier du projet est en cours de modification.

2. Copiez les dossiers "app" et "resources" de cette mise à jour.

3. Collez-les dans :
   C:\Users\Ghizouani\Desktop\GestionBibliotheque

4. Lorsque Windows demande de fusionner les dossiers et remplacer
   AdminPanelProvider.php, acceptez.

5. Dans CMD, ouvrez le projet :
   cd /d "C:\Users\Ghizouani\Desktop\GestionBibliotheque"

6. Videz le cache Laravel :
   php artisan optimize:clear

7. Si le serveur n'est pas lancé :
   php artisan serve

8. Ouvrez :
   http://127.0.0.1:8000/admin

Résultat :
- Footer avec le nom Abdessamad EL GHAZOUANI.
- Liens GitHub et LinkedIn.
- Nouvelle page Contact dans le menu Filament.
- Email : elghazouanisamad@gmail.com.
