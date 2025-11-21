import { useNavigate } from "react-router-dom";
import { Card, CardContent, CardFooter, CardHeader } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Instagram, Facebook, MessageCircle, Calendar, DollarSign } from "lucide-react";
import { Campaign } from "@/pages/Campaigns";

interface CampaignCardProps {
  campaign: Campaign;
}

const NetworkIcon = ({ network }: { network: string }) => {
  switch (network) {
    case "instagram":
      return <Instagram className="h-4 w-4" />;
    case "facebook":
      return <Facebook className="h-4 w-4" />;
    case "whatsapp":
      return <MessageCircle className="h-4 w-4" />;
    case "snapchat":
      return (
        <svg className="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12.206 2.024c-1.686 0-3.044.863-4.032 2.566-.686 1.182-.974 2.66-1.074 4.057-.075 1.043-.13 2.08-.31 3.017-.294 1.535-.926 2.66-2.03 3.604-.187.16-.382.31-.586.453-.227.158-.36.4-.36.655 0 .39.29.71.665.756.75.093 1.526.134 2.29.197 1.007.084 2.04.168 3.047.337.156.026.232.058.28.186.364.947 1.067 1.515 2.04 1.697.165.03.337.046.505.046.618 0 1.127-.21 1.486-.616.23-.26.396-.577.5-.927.048-.162.115-.204.275-.232 1.006-.177 2.042-.254 3.05-.337.766-.063 1.54-.104 2.29-.197.375-.046.665-.366.665-.756 0-.255-.133-.497-.36-.655-.204-.143-.4-.293-.586-.453-1.104-.944-1.736-2.07-2.03-3.604-.18-.937-.235-1.974-.31-3.017-.1-1.397-.388-2.875-1.074-4.057-.988-1.703-2.346-2.566-4.032-2.566z"/>
        </svg>
      );
    default:
      return null;
  }
};

export const CampaignCard = ({ campaign }: CampaignCardProps) => {
  const navigate = useNavigate();

  const handleViewDetails = () => {
    navigate(`/dashboard/campaigns/${campaign.id}`);
  };

  const getStatusBadge = () => {
    switch (campaign.status) {
      case "new":
        return <Badge className="bg-green-500 hover:bg-green-600">Nouveau</Badge>;
      case "expiring":
        return <Badge variant="destructive">Expire bientôt</Badge>;
      case "active":
        return <Badge className="bg-blue-500 hover:bg-blue-600">En cours</Badge>;
      case "completed":
        return <Badge variant="secondary">Terminée</Badge>;
      default:
        return null;
    }
  };

  return (
    <Card className="group overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
      {/* Image */}
      <div className="relative aspect-video overflow-hidden">
        <img
          src={campaign.imageUrl}
          alt={campaign.name}
          className="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110"
        />
        <div className="absolute top-3 right-3">
          {getStatusBadge()}
        </div>
      </div>

      <CardHeader className="space-y-2">
        <h3 className="text-lg font-semibold text-foreground line-clamp-1">
          {campaign.name}
        </h3>
        <p className="text-sm text-muted-foreground">{campaign.client}</p>
      </CardHeader>

      <CardContent className="space-y-4">
        {/* Description */}
        <p className="text-sm text-muted-foreground line-clamp-2">
          {campaign.description}
        </p>

        {/* Réseaux sociaux */}
        <div className="flex items-center gap-2">
          <span className="text-xs text-muted-foreground">Réseaux:</span>
          <div className="flex gap-2">
            {campaign.networks.map((network) => (
              <div
                key={network}
                className="flex items-center justify-center h-8 w-8 rounded-full bg-accent text-accent-foreground"
              >
                <NetworkIcon network={network} />
              </div>
            ))}
          </div>
        </div>

        {/* Budget et Deadline */}
        <div className="grid grid-cols-2 gap-3">
          <div className="flex items-center gap-2">
            <div className="flex items-center justify-center h-8 w-8 rounded-full bg-green-50 dark:bg-green-950">
              <DollarSign className="h-4 w-4 text-green-600" />
            </div>
            <div>
              <p className="text-xs text-muted-foreground">Budget</p>
              <p className="text-sm font-semibold text-foreground">
                {campaign.budget.toLocaleString()} FCFA
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2">
            <div className="flex items-center justify-center h-8 w-8 rounded-full bg-blue-50 dark:bg-blue-950">
              <Calendar className="h-4 w-4 text-blue-600" />
            </div>
            <div>
              <p className="text-xs text-muted-foreground">Délai</p>
              <p className="text-sm font-semibold text-foreground">
                {campaign.deadlineDays > 0 ? `${campaign.deadlineDays} jour${campaign.deadlineDays > 1 ? 's' : ''}` : 'Expiré'}
              </p>
            </div>
          </div>
        </div>
      </CardContent>

      <CardFooter>
        <Button className="w-full" variant="default" onClick={handleViewDetails}>
          Voir détails
        </Button>
      </CardFooter>
    </Card>
  );
};
