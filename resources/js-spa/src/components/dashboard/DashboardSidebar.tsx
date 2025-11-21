import { NavLink, useNavigate } from "react-router-dom";
import { Home, FileText, DollarSign, User, Settings as SettingsIcon, LogOut, Users } from "lucide-react";
import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarMenu,
  SidebarMenuItem,
  SidebarMenuButton,
  useSidebar,
} from "@/components/ui/sidebar";
import { toast } from "sonner";
import { useAuth } from "@/hooks/useAuth";

const menuItems = [
  { title: "Accueil", url: "/dashboard", icon: Home },
  { title: "Campagnes", url: "/dashboard/campaigns", icon: FileText },
  { title: "Revenus", url: "/dashboard/earnings", icon: DollarSign },
  { title: "Mon Profil", url: "/profile", icon: User },
  { title: "Paramètres", url: "/settings", icon: SettingsIcon },
];

export const DashboardSidebar = () => {
  const { open } = useSidebar();
  const navigate = useNavigate();
  const { logout } = useAuth();

  const handleLogout = async () => {
    try {
      await logout();
      toast.success("Déconnexion réussie");
      navigate("/auth");
    } catch (error) {
      toast.error("Erreur lors de la déconnexion");
    }
  };

  return (
    <Sidebar className="border-r border-border" collapsible="icon">
      <SidebarContent>
        {/* Logo */}
        <div className="p-4 border-b border-border">
          <div className="flex items-center gap-2">
            <Users className="h-8 w-8 text-primary" />
            {open && (
              <span className="text-xl font-bold text-foreground">POPSPACE</span>
            )}
          </div>
        </div>

        {/* Menu Navigation */}
        <SidebarGroup>
          <SidebarGroupContent className="px-2 py-4">
            <SidebarMenu className="space-y-1">
              {menuItems.map((item) => (
                <SidebarMenuItem key={item.title}>
                  <SidebarMenuButton asChild>
                    <NavLink
                      to={item.url}
                      end
                      className={({ isActive }) =>
                        `flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${
                          isActive
                            ? "bg-accent text-accent-foreground font-medium"
                            : "text-muted-foreground hover:bg-muted hover:text-foreground"
                        }`
                      }
                    >
                      <item.icon className="h-5 w-5" />
                      {open && <span>{item.title}</span>}
                    </NavLink>
                  </SidebarMenuButton>
                </SidebarMenuItem>
              ))}

              {/* Déconnexion */}
              <SidebarMenuItem>
                <SidebarMenuButton asChild>
                  <button
                    onClick={handleLogout}
                    className="flex items-center gap-3 px-3 py-2 rounded-md transition-colors text-muted-foreground hover:bg-muted hover:text-foreground w-full"
                  >
                    <LogOut className="h-5 w-5" />
                    {open && <span>Déconnexion</span>}
                  </button>
                </SidebarMenuButton>
              </SidebarMenuItem>
            </SidebarMenu>
          </SidebarGroupContent>
        </SidebarGroup>
      </SidebarContent>
    </Sidebar>
  );
};
