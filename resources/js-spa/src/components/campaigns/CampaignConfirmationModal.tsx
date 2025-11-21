import { useState } from "react";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import { Label } from "@/components/ui/label";

type CampaignConfirmationModalProps = {
  isOpen: boolean;
  onClose: () => void;
  onConfirm: () => void;
  campaignName: string;
  budget: number;
  deadline: string;
};

export const CampaignConfirmationModal = ({
  isOpen,
  onClose,
  onConfirm,
  campaignName,
  budget,
  deadline,
}: CampaignConfirmationModalProps) => {
  const [acceptedTerms, setAcceptedTerms] = useState(false);

  const handleConfirm = () => {
    if (acceptedTerms) {
      onConfirm();
      setAcceptedTerms(false);
    }
  };

  const handleClose = () => {
    setAcceptedTerms(false);
    onClose();
  };

  return (
    <Dialog open={isOpen} onOpenChange={handleClose}>
      <DialogContent className="sm:max-w-[500px]">
        <DialogHeader>
          <DialogTitle className="text-2xl">
            Confirmer votre participation
          </DialogTitle>
          <DialogDescription>
            Voulez-vous participer à cette campagne ?
          </DialogDescription>
        </DialogHeader>

        <div className="space-y-4 py-4">
          {/* Campaign Summary */}
          <div className="bg-muted rounded-lg p-4 space-y-2">
            <h3 className="font-semibold text-lg">{campaignName}</h3>
            <div className="flex justify-between text-sm">
              <span className="text-muted-foreground">Rémunération :</span>
              <span className="font-medium">{budget.toLocaleString()} FCFA</span>
            </div>
            <div className="flex justify-between text-sm">
              <span className="text-muted-foreground">Date limite :</span>
              <span className="font-medium">
                {new Date(deadline).toLocaleDateString("fr-FR")}
              </span>
            </div>
          </div>

          {/* Obligations */}
          <div className="bg-card border rounded-lg p-4">
            <p className="font-medium mb-2">Rappel des obligations :</p>
            <ul className="text-sm text-muted-foreground space-y-1">
              <li>• Respecter toutes les consignes fournies</li>
              <li>• Utiliser les hashtags obligatoires</li>
              <li>• Publier avant la date limite</li>
              <li>• Garder la publication en ligne 7 jours minimum</li>
              <li>• Soumettre une preuve de publication (capture d'écran)</li>
            </ul>
          </div>

          {/* Terms Acceptance */}
          <div className="flex items-start space-x-3 pt-2">
            <Checkbox
              id="terms"
              checked={acceptedTerms}
              onCheckedChange={(checked) => setAcceptedTerms(checked === true)}
            />
            <Label
              htmlFor="terms"
              className="text-sm leading-relaxed cursor-pointer"
            >
              J'accepte les conditions de la campagne et je m'engage à respecter
              toutes les obligations mentionnées ci-dessus.
            </Label>
          </div>
        </div>

        <DialogFooter className="gap-2">
          <Button variant="outline" onClick={handleClose}>
            Annuler
          </Button>
          <Button onClick={handleConfirm} disabled={!acceptedTerms}>
            Confirmer ma participation
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
};
