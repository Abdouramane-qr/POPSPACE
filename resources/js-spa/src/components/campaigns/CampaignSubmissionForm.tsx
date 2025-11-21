import { useState } from "react";
import { useForm } from "react-hook-form";
import { z } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { FileUpload } from "@/components/ui/file-upload";
import { Calendar } from "@/components/ui/calendar";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { format } from "date-fns";
import { cn } from "@/lib/utils";
import { CalendarIcon, Check, X, AlertCircle, Instagram, Facebook, MessageCircle } from "lucide-react";
import { useToast } from "@/hooks/use-toast";

const networkIcons = {
  instagram: Instagram,
  snapchat: MessageCircle,
  facebook: Facebook,
  whatsapp: MessageCircle,
};

const submissionSchema = z.object({
  network: z.string().min(1, "Veuillez sélectionner un réseau social"),
  postUrl: z.string().url("Veuillez entrer une URL valide").min(1, "Le lien est requis"),
  screenshot: z.instanceof(File).optional(),
  statsScreenshot: z.instanceof(File).optional(),
  viewsCount: z.coerce.number().min(0, "Le nombre de vues doit être positif"),
  publicationDate: z.date({ required_error: "La date de publication est requise" }),
  adminNotes: z.string().optional(),
});

type SubmissionFormData = z.infer<typeof submissionSchema>;

type CampaignSubmissionFormProps = {
  campaignId: string;
  availableNetworks: readonly ("instagram" | "snapchat" | "facebook" | "whatsapp")[];
  onSubmitSuccess: () => void;
};

export const CampaignSubmissionForm = ({
  campaignId,
  availableNetworks,
  onSubmitSuccess,
}: CampaignSubmissionFormProps) => {
  const { toast } = useToast();
  const [screenshot, setScreenshot] = useState<File | null>(null);
  const [statsScreenshot, setStatsScreenshot] = useState<File | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const {
    register,
    handleSubmit,
    formState: { errors, isValid },
    setValue,
    watch,
  } = useForm<SubmissionFormData>({
    resolver: zodResolver(submissionSchema),
    mode: "onChange",
  });

  const watchedNetwork = watch("network");
  const watchedPostUrl = watch("postUrl");
  const watchedDate = watch("publicationDate");

  const onSubmit = async (data: SubmissionFormData) => {
    setIsSubmitting(true);

    // Simulate API call
    await new Promise((resolve) => setTimeout(resolve, 1500));

    console.log("Submission data:", {
      ...data,
      screenshot,
      statsScreenshot,
      campaignId,
    });

    setIsSubmitting(false);
    onSubmitSuccess();
  };

  const handleSaveDraft = () => {
    toast({
      title: "Brouillon enregistré",
      description: "Vos informations ont été sauvegardées.",
    });
  };

  const isFormComplete = isValid && screenshot && watchedPostUrl;

  return (
    <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
      {/* Section 1 - Social Network */}
      <Card className="p-6">
        <h3 className="text-lg font-semibold mb-4">1. Réseau social</h3>
        <div className="space-y-2">
          <Label htmlFor="network">Sélectionnez le réseau social *</Label>
          <Select onValueChange={(value) => setValue("network", value)}>
            <SelectTrigger id="network">
              <SelectValue placeholder="Choisir un réseau" />
            </SelectTrigger>
            <SelectContent>
              {availableNetworks.map((network) => {
                const Icon = networkIcons[network];
                return (
                  <SelectItem key={network} value={network}>
                    <div className="flex items-center gap-2">
                      <Icon className="w-4 h-4" />
                      <span className="capitalize">{network}</span>
                    </div>
                  </SelectItem>
                );
              })}
            </SelectContent>
          </Select>
          {errors.network && (
            <p className="text-sm text-destructive">{errors.network.message}</p>
          )}
        </div>
      </Card>

      {/* Section 2 - Proof of Publication */}
      <Card className="p-6">
        <h3 className="text-lg font-semibold mb-4">2. Preuve de publication</h3>
        <div className="space-y-6">
          {/* Post URL */}
          <div className="space-y-2">
            <Label htmlFor="postUrl">Lien de la publication *</Label>
            <Input
              id="postUrl"
              type="url"
              placeholder="https://instagram.com/p/..."
              {...register("postUrl")}
            />
            {errors.postUrl && (
              <p className="text-sm text-destructive">{errors.postUrl.message}</p>
            )}
          </div>

          {/* Screenshot Upload */}
          <div className="space-y-2">
            <Label>Capture d'écran de la publication *</Label>
            <FileUpload
              accept="image/png,image/jpeg"
              maxSize={5 * 1024 * 1024} // 5MB
              onFileSelect={(file) => {
                setScreenshot(file);
                setValue("screenshot", file);
              }}
              preview={screenshot}
            />
            <p className="text-xs text-muted-foreground">
              Formats acceptés : JPG, PNG (max 5MB)
            </p>
          </div>

          {/* Stats Screenshot Upload */}
          <div className="space-y-2">
            <Label>Capture d'écran des statistiques (optionnel)</Label>
            <FileUpload
              accept="image/png,image/jpeg"
              maxSize={5 * 1024 * 1024}
              onFileSelect={(file) => {
                setStatsScreenshot(file);
                setValue("statsScreenshot", file);
              }}
              preview={statsScreenshot}
            />
          </div>

          {/* Views Count */}
          <div className="space-y-2">
            <Label htmlFor="viewsCount">Nombre de vues *</Label>
            <Input
              id="viewsCount"
              type="number"
              min="0"
              placeholder="Ex: 1250"
              {...register("viewsCount")}
            />
            {errors.viewsCount && (
              <p className="text-sm text-destructive">{errors.viewsCount.message}</p>
            )}
          </div>
        </div>
      </Card>

      {/* Section 3 - Additional Information */}
      <Card className="p-6">
        <h3 className="text-lg font-semibold mb-4">3. Informations supplémentaires</h3>
        <div className="space-y-6">
          {/* Publication Date */}
          <div className="space-y-2">
            <Label>Date et heure de publication *</Label>
            <Popover>
              <PopoverTrigger asChild>
                <Button
                  variant="outline"
                  className={cn(
                    "w-full justify-start text-left font-normal",
                    !watchedDate && "text-muted-foreground"
                  )}
                >
                  <CalendarIcon className="mr-2 h-4 w-4" />
                  {watchedDate ? format(watchedDate, "PPP 'à' HH:mm") : "Sélectionner une date"}
                </Button>
              </PopoverTrigger>
              <PopoverContent className="w-auto p-0" align="start">
                <Calendar
                  mode="single"
                  selected={watchedDate}
                  onSelect={(date) => date && setValue("publicationDate", date)}
                  initialFocus
                  className="pointer-events-auto"
                />
              </PopoverContent>
            </Popover>
            {errors.publicationDate && (
              <p className="text-sm text-destructive">{errors.publicationDate.message}</p>
            )}
          </div>

          {/* Admin Notes */}
          <div className="space-y-2">
            <Label htmlFor="adminNotes">Notes pour l'administrateur (optionnel)</Label>
            <Textarea
              id="adminNotes"
              placeholder="Ajoutez des informations complémentaires..."
              rows={4}
              {...register("adminNotes")}
            />
          </div>
        </div>
      </Card>

      {/* Section 4 - Automatic Verification */}
      <Card className="p-6">
        <h3 className="text-lg font-semibold mb-4">4. Vérification</h3>
        <div className="space-y-3">
          <div className="flex items-center gap-2">
            {watchedPostUrl ? (
              <Check className="w-5 h-5 text-green-600" />
            ) : (
              <X className="w-5 h-5 text-muted-foreground" />
            )}
            <span className={watchedPostUrl ? "text-foreground" : "text-muted-foreground"}>
              Lien fourni
            </span>
          </div>
          <div className="flex items-center gap-2">
            {screenshot ? (
              <Check className="w-5 h-5 text-green-600" />
            ) : (
              <X className="w-5 h-5 text-muted-foreground" />
            )}
            <span className={screenshot ? "text-foreground" : "text-muted-foreground"}>
              Capture d'écran uploadée
            </span>
          </div>
          <div className="flex items-center gap-2">
            <AlertCircle className="w-5 h-5 text-orange-500" />
            <span className="text-muted-foreground">En attente de validation admin</span>
          </div>
        </div>
      </Card>

      {/* Action Buttons */}
      <div className="flex flex-col sm:flex-row gap-3">
        <Button
          type="submit"
          className="flex-1"
          size="lg"
          disabled={!isFormComplete || isSubmitting}
        >
          {isSubmitting ? "Soumission en cours..." : "Soumettre pour validation"}
        </Button>
        <Button
          type="button"
          variant="secondary"
          size="lg"
          onClick={handleSaveDraft}
        >
          Enregistrer brouillon
        </Button>
        <Button
          type="button"
          variant="outline"
          size="lg"
          onClick={() => window.history.back()}
        >
          Annuler
        </Button>
      </div>

      {!isFormComplete && (
        <p className="text-sm text-destructive text-center">
          Veuillez remplir tous les champs requis avant de soumettre
        </p>
      )}
    </form>
  );
};
