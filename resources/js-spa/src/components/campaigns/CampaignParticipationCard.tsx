import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Instagram, MessageCircle as Snapchat, Facebook, MessageCircle } from "lucide-react";
import { Check, X, Calendar, Users } from "lucide-react";

type CampaignParticipationCardProps = {
  budget: number;
  networks: readonly ("instagram" | "snapchat" | "facebook" | "whatsapp")[];
  deadline: string;
  deadlineDays: number;
  placesAvailable: number;
  placesTotal: number;
  requirements: Array<{ label: string; met: boolean }>;
  hasAccepted: boolean;
  onAccept: () => void;
  onRefuse: () => void;
  onSubmit?: () => void;
};

const networkIcons = {
  instagram: Instagram,
  snapchat: Snapchat,
  facebook: Facebook,
  whatsapp: MessageCircle,
};

export const CampaignParticipationCard = ({
  budget,
  networks,
  deadline,
  deadlineDays,
  placesAvailable,
  placesTotal,
  requirements,
  hasAccepted,
  onAccept,
  onRefuse,
  onSubmit,
}: CampaignParticipationCardProps) => {
  return (
    <Card className="p-6 space-y-6">
      {/* Budget */}
      <div className="text-center pb-6 border-b">
        <p className="text-sm text-muted-foreground mb-1">Rémunération</p>
        <p className="text-4xl font-bold text-primary">
          {budget.toLocaleString()} <span className="text-2xl">FCFA</span>
        </p>
      </div>

      {/* Social Networks */}
      <div>
        <p className="text-sm font-medium mb-3">Réseaux requis</p>
        <div className="flex gap-2">
          {networks.map((network) => {
            const Icon = networkIcons[network];
            return (
              <Badge key={network} variant="outline" className="flex items-center gap-2 py-2">
                <Icon className="w-4 h-4" />
                <span className="capitalize">{network}</span>
              </Badge>
            );
          })}
        </div>
      </div>

      {/* Deadline */}
      <div className="flex items-center gap-3 text-sm">
        <Calendar className="w-5 h-5 text-muted-foreground" />
        <div>
          <p className="font-medium">Date limite</p>
          <p className="text-muted-foreground">
            {new Date(deadline).toLocaleDateString("fr-FR")} ({deadlineDays} jours)
          </p>
        </div>
      </div>

      {/* Available Places */}
      <div className="flex items-center gap-3 text-sm">
        <Users className="w-5 h-5 text-muted-foreground" />
        <div>
          <p className="font-medium">Places disponibles</p>
          <p className="text-muted-foreground">
            {placesAvailable}/{placesTotal} places
          </p>
        </div>
      </div>

      {/* Requirements */}
      <div>
        <p className="text-sm font-medium mb-3">Critères requis</p>
        <div className="space-y-2">
          {requirements.map((req, index) => (
            <div key={index} className="flex items-center gap-2 text-sm">
              {req.met ? (
                <Check className="w-5 h-5 text-green-600 flex-shrink-0" />
              ) : (
                <X className="w-5 h-5 text-destructive flex-shrink-0" />
              )}
              <span className={req.met ? "text-foreground" : "text-muted-foreground"}>
                {req.label}
              </span>
            </div>
          ))}
        </div>
      </div>

      {/* Action Buttons */}
      <div className="space-y-2 pt-4">
        {hasAccepted ? (
          <Button className="w-full" size="lg" onClick={onSubmit}>
            Soumettre ma publication
          </Button>
        ) : (
          <>
            <Button 
              className="w-full" 
              size="lg"
              onClick={onAccept}
              disabled={requirements.some(r => !r.met)}
            >
              Accepter la campagne
            </Button>
            <Button
              variant="outline"
              className="w-full"
              size="lg"
              onClick={onRefuse}
            >
              Refuser
            </Button>
          </>
        )}
      </div>

      {requirements.some(r => !r.met) && !hasAccepted && (
        <p className="text-xs text-destructive text-center">
          Vous ne remplissez pas tous les critères requis
        </p>
      )}
    </Card>
  );
};
