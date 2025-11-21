import { Button } from "@/components/ui/button";
import { SidebarTrigger } from "@/components/ui/sidebar";
import { Switch } from "@/components/ui/switch";
import { Label } from "@/components/ui/label";
import { useNavigate } from "react-router-dom";
import { Shield, User } from "lucide-react";
import { useState } from "react";

export const AdminHeader = () => {
  const navigate = useNavigate();
  const [isAdminView, setIsAdminView] = useState(true);

  const handleViewSwitch = (checked: boolean) => {
    setIsAdminView(checked);
    if (!checked) {
      navigate("/dashboard");
    }
  };

  return (
    <header className="h-16 border-b border-slate-700 bg-slate-900 dark:bg-slate-950 flex items-center justify-between px-4">
      <div className="flex items-center gap-4">
        <SidebarTrigger className="text-slate-300 hover:text-white" />
        <h1 className="text-xl font-bold text-white flex items-center gap-2">
          <Shield className="h-5 w-5 text-primary" />
          Administration POPSPACE
        </h1>
      </div>
      
      <div className="flex items-center gap-3">
        <Label htmlFor="admin-view" className="text-sm text-slate-300 flex items-center gap-2">
          <User className="h-4 w-4" />
          Vue Utilisateur
        </Label>
        <Switch
          id="admin-view"
          checked={isAdminView}
          onCheckedChange={handleViewSwitch}
        />
        <Label htmlFor="admin-view" className="text-sm text-white flex items-center gap-2 font-medium">
          <Shield className="h-4 w-4 text-primary" />
          Vue Admin
        </Label>
      </div>
    </header>
  );
};
