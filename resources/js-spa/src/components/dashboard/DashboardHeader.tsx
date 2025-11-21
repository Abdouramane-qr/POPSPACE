import { Button } from "@/components/ui/button";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { SidebarTrigger } from "@/components/ui/sidebar";
import { useNavigate } from "react-router-dom";
import { useAuth } from "@/hooks/useAuth";
import { useProfile } from "@/hooks/useProfile";
import { NotificationBell } from "@/components/notifications/NotificationBell";
import { ThemeToggle } from "../ThemeToggle";
import { GlobalSearch } from "@/components/search/GlobalSearch";

export const DashboardHeader = () => {
  const navigate = useNavigate();
  const { user, signOut } = useAuth();
  const { profile } = useProfile(user?.id);

  const handleLogout = async () => {
    await signOut();
    navigate("/auth");
  };

  const getInitials = () => {
    if (!profile?.profile) return user?.pseudonyme?.[0]?.toUpperCase() || "?";
    const prenoms = profile.profile.prenoms?.[0] || "";
    const nom = profile.profile.nom?.[0] || "";
    return `${prenoms}${nom}`.toUpperCase() || "?";
  };

  return (
    <header className="sticky top-0 z-40 h-14 md:h-16 border-b border-border bg-card/80 backdrop-blur-md">
      <div className="flex h-full items-center justify-between px-3 md:px-6 gap-2 md:gap-4">
        {/* Left: Sidebar trigger (desktop) + Logo (mobile) */}
        <div className="flex items-center gap-2 md:gap-4">
          <SidebarTrigger className="hidden md:flex" />
          <h2 className="text-base md:text-lg font-semibold text-foreground">
            <span className="md:hidden">POPSPACE</span>
            <span className="hidden md:inline">Tableau de bord</span>
          </h2>
        </div>

        {/* Center: Global Search */}
        <div className="flex-1 max-w-md">
          <GlobalSearch />
        </div>

        {/* Right: Notifications + Avatar */}
        <div className="flex items-center gap-1 md:gap-2">
          {/* Theme Toggle */}
          <ThemeToggle />
          
          {/* Notifications */}
          <NotificationBell />

          {/* Avatar Dropdown */}
          <DropdownMenu>
            <DropdownMenuTrigger asChild>
              <Button variant="ghost" size="icon" className="rounded-full h-9 w-9 md:h-10 md:w-10">
                <Avatar className="h-8 w-8 md:h-9 md:w-9">
                  <AvatarImage src={profile?.profile?.avatar_url || ""} alt={user?.pseudonyme} />
                  <AvatarFallback className="bg-primary text-primary-foreground text-xs md:text-sm">
                    {getInitials()}
                  </AvatarFallback>
                </Avatar>
              </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="w-56">
              <DropdownMenuLabel>
                <div className="flex flex-col space-y-1">
                  <p className="text-sm font-medium">{user?.pseudonyme}</p>
                  <p className="text-xs text-muted-foreground">
                    {profile?.profile?.prenoms} {profile?.profile?.nom}
                  </p>
                </div>
              </DropdownMenuLabel>
              <DropdownMenuSeparator />
              <DropdownMenuItem onClick={() => navigate("/profile")}>
                Mon Profil
              </DropdownMenuItem>
              <DropdownMenuItem onClick={() => navigate("/settings")}>
                Paramètres
              </DropdownMenuItem>
              <DropdownMenuSeparator />
              <DropdownMenuItem onClick={handleLogout} className="text-destructive">
                Déconnexion
              </DropdownMenuItem>
            </DropdownMenuContent>
          </DropdownMenu>
        </div>
      </div>
    </header>
  );
};
