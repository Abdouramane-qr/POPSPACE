import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { CheckCircle2 } from "lucide-react";

type SubmissionSuccessModalProps = {
  isOpen: boolean;
  onClose: () => void;
};

export const SubmissionSuccessModal = ({
  isOpen,
  onClose,
}: SubmissionSuccessModalProps) => {
  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[500px]">
        <DialogHeader className="text-center">
          <div className="flex justify-center mb-4">
            <div className="p-3 rounded-full bg-green-100 dark:bg-green-900/20">
              <CheckCircle2 className="w-12 h-12 text-green-600 dark:text-green-500 animate-scale-in" />
            </div>
          </div>
          <DialogTitle className="text-2xl text-center">
            Publication soumise avec succès !
          </DialogTitle>
          <DialogDescription className="text-center pt-2">
            Un administrateur va valider votre publication sous 24-48h.
            Vous recevrez une notification une fois la validation effectuée.
          </DialogDescription>
        </DialogHeader>

        <div className="bg-muted rounded-lg p-4 my-4">
          <h4 className="font-medium mb-2">Prochaines étapes :</h4>
          <ul className="text-sm text-muted-foreground space-y-2">
            <li className="flex items-start gap-2">
              <span className="text-primary mt-0.5">1.</span>
              <span>Votre publication est en cours de vérification</span>
            </li>
            <li className="flex items-start gap-2">
              <span className="text-primary mt-0.5">2.</span>
              <span>L'administrateur validera le respect des consignes</span>
            </li>
            <li className="flex items-start gap-2">
              <span className="text-primary mt-0.5">3.</span>
              <span>Vous recevrez votre rémunération après validation</span>
            </li>
          </ul>
        </div>

        <DialogFooter>
          <Button onClick={onClose} className="w-full" size="lg">
            Retour à mes campagnes
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
};
