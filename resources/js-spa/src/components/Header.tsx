import { Link } from "react-router-dom";
import { Button } from "./ui/button";
import { Users } from "lucide-react";
import { ThemeToggle } from "./ThemeToggle";

const Header = () => {
  return (
    <header className="sticky top-0 z-50 w-full border-b border-border bg-card/80 backdrop-blur-md">
      <div className="container mx-auto flex h-16 items-center justify-between px-4 md:px-6">
        <Link to="/" className="flex items-center gap-2 transition-transform hover:scale-105">
          <Users className="h-7 w-7 text-primary" />
          <span className="text-2xl font-bold text-foreground">POPSPACE</span>
        </Link>

        <nav className="flex items-center gap-2 md:gap-4">
          <ThemeToggle />
          <Link to="/auth">
            <Button variant="ghost" size="default">
              Connexion
            </Button>
          </Link>
          <Link to="/signup">
            <Button variant="default" size="default">
              Inscription
            </Button>
          </Link>
        </nav>
      </div>
    </header>
  );
};

export default Header;
