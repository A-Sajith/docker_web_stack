# Docker Todo List 

Une application Todo List simple déployée avec Docker Compose, utilisant Nginx, PHP et MySQL.

Cette version utilise une base MySQL à créer manuellement pour plus de contrôle lors du développement et de la démonstration.

---

## Fonctionnalités

- Ajouter une tâche
- Supprimer une tâche
- Interface simple en PHP
- Architecture conteneurisée avec Docker Compose

---

## Architecture du projet


docker_web_stack
│
├── docker-compose.yml # Définition des services Docker
├── README.md # Ce fichier
│
├── nginx
│ └── default.conf # Configuration Nginx
│
├── php
│ └── Dockerfile # Dockerfile PHP avec extension mysqli
│
└── app
├── index.php # Page principale, affichage des tâches
├── add.php # Ajout de tâche
└── delete.php # Suppression de tâche


---

## Pré-requis

- Docker Desktop (Windows / Linux / Mac)
- Docker Compose
- Navigateur web (Chrome, Firefox…)

---

## Installation & Lancement

1. Cloner le projet :

```bash
git clone https://github.com/A-Sajith/docker_web_stack.git
cd docker_web_stack
```
Lancer Docker Compose :
```bash
docker compose up -d
```
Les services démarrent : Nginx, PHP et MySQL.

Pour MySQL il faut crée la table tasks donc pour sa il faut faire :
```bash
docker exec -it docker_web_stack-mysql-1 mysql -u root -p

Mot de passe : root
```
Puis dans MySQL :

CREATE DATABASE todolist;
USE todolist;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL
);

Accéder à l'application :
http://localhost:8080