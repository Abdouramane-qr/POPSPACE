import { Link } from "react-router-dom";
import { Users, Mail, MapPin } from "lucide-react";

const Footer = () => {
  return (
    <footer className="border-t border-border bg-card">
      <div className="container mx-auto px-4 py-12 md:px-6">
        <div className="grid gap-8 md:grid-cols-4">
          <div className="space-y-4">
            <div className="flex items-center gap-2">
              <Users className="h-6 w-6 text-primary" />
              <span className="text-xl font-bold text-foreground">POPSPACE</span>
            </div>
            <p className="text-sm text-muted-foreground">
              Votre plateforme de gestion de campagnes marketing d'influence au Burkina Faso.
            </p>
          </div>

          <div>
            <h3 className="mb-4 text-sm font-semibold text-foreground">Produit</h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  Fonctionnalités
                </Link>
              </li>
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  Tarifs
                </Link>
              </li>
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  FAQ
                </Link>
              </li>
            </ul>
          </div>

          <div>
            <h3 className="mb-4 text-sm font-semibold text-foreground">Entreprise</h3>
            <ul className="space-y-2 text-sm">
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  À propos
                </Link>
              </li>
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  Blog
                </Link>
              </li>
              <li>
                <Link to="#" className="text-muted-foreground transition-colors hover:text-primary">
                  Carrières
                </Link>
              </li>
            </ul>
          </div>

          <div>
            <h3 className="mb-4 text-sm font-semibold text-foreground">Contact</h3>
            <ul className="space-y-3 text-sm">
              <li className="flex items-start gap-2 text-muted-foreground">
                <Mail className="mt-0.5 h-4 w-4 text-primary" />
                <span>contact@popspace.bf</span>
              </li>
              <li className="flex items-start gap-2 text-muted-foreground">
                <MapPin className="mt-0.5 h-4 w-4 text-primary" />
                <span>Ouagadougou, Burkina Faso</span>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-12 border-t border-border pt-6 text-center text-sm text-muted-foreground">
          <p>&copy; 2025 POPSPACE. Tous droits réservés.</p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
