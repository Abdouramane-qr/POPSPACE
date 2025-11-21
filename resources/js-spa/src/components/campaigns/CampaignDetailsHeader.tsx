import { Link } from "react-router-dom";
import { ChevronRight } from "lucide-react";
import { Badge } from "@/components/ui/badge";

type CampaignDetailsHeaderProps = {
  imageUrl: string;
  status: "new" | "expiring" | "active" | "completed";
  name: string;
};

const statusConfig = {
  new: { label: "Nouveau", variant: "default" as const },
  expiring: { label: "Expire bientôt", variant: "destructive" as const },
  active: { label: "En cours", variant: "secondary" as const },
  completed: { label: "Terminée", variant: "outline" as const },
};

export const CampaignDetailsHeader = ({
  imageUrl,
  status,
  name,
}: CampaignDetailsHeaderProps) => {
  const statusInfo = statusConfig[status];

  return (
    <div className="relative">
      {/* Hero Image */}
      <div className="relative h-[300px] w-full overflow-hidden">
        <img
          src={imageUrl}
          alt={name}
          className="w-full h-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-background/80 to-transparent" />
        
        {/* Status Badge */}
        <div className="absolute top-6 right-6">
          <Badge variant={statusInfo.variant} className="text-sm px-3 py-1">
            {statusInfo.label}
          </Badge>
        </div>
      </div>

      {/* Breadcrumb */}
      <div className="container mx-auto px-4">
        <div className="py-4 flex items-center gap-2 text-sm text-muted-foreground">
          <Link to="/dashboard" className="hover:text-foreground transition-colors">
            Dashboard
          </Link>
          <ChevronRight className="w-4 h-4" />
          <Link to="/dashboard/campaigns" className="hover:text-foreground transition-colors">
            Campagnes
          </Link>
          <ChevronRight className="w-4 h-4" />
          <span className="text-foreground font-medium">{name}</span>
        </div>
      </div>
    </div>
  );
};
