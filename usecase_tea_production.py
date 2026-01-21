class UseCase:
    def __init__(self, name):
        self.name = name
        self.includes = []

    def add_include(self, usecase):
        self.includes.append(usecase)

    def __repr__(self):
        includes_names = [uc.name for uc in self.includes]
        return f"UseCase(name={self.name}, includes={includes_names})"


class Actor:
    def __init__(self, name):
        self.name = name
        self.usecases = []

    def add_usecase(self, usecase):
        self.usecases.append(usecase)

    def __repr__(self):
        usecase_names = [uc.name for uc in self.usecases]
        return f"Actor(name={self.name}, usecases={usecase_names})"


# Création des cas d'utilisation
authentifier = UseCase("s'authentifier")
gestion_production = UseCase("Gestion de Production")
consulter_rapports = UseCase("Consulter les rapports et les statistique")
gestion_fertilisants = UseCase("Gestion des fertilisants")
gestion_categorie = UseCase("Gestion des categorie du THE")
suivi_parcelles = UseCase("Suivie des parcelles")
suivi_periode = UseCase("suivie par periode")

# Ajout des inclusions vers le cas d'authentification
gestion_production.add_include(authentifier)
consulter_rapports.add_include(authentifier)
gestion_fertilisants.add_include(authentifier)
gestion_categorie.add_include(authentifier)
suivi_parcelles.add_include(authentifier)
suivi_periode.add_include(authentifier)

# Création des acteurs
vulgarisateur = Actor("Vulgarisateur")
directeur_agronomique = Actor("Directeur Agronomique")

# Association des cas d'utilisation aux acteurs
vulgarisateur.add_usecase(gestion_production)
vulgarisateur.add_usecase(consulter_rapports)
vulgarisateur.add_usecase(gestion_fertilisants)
vulgarisateur.add_usecase(gestion_categorie)
vulgarisateur.add_usecase(suivi_parcelles)
vulgarisateur.add_usecase(suivi_periode)

directeur_agronomique.add_usecase(gestion_production)
directeur_agronomique.add_usecase(consulter_rapports)

# Affichage simple
print(vulgarisateur)
print(directeur_agronomique)
