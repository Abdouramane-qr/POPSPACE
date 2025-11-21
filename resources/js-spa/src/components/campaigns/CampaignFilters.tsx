import { Label } from "@/components/ui/label";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Instagram, Facebook, MessageCircle } from "lucide-react";

interface CampaignFiltersProps {
  selectedNetwork: string;
  selectedBudget: string;
  selectedDeadline: string;
  onNetworkChange: (value: string) => void;
  onBudgetChange: (value: string) => void;
  onDeadlineChange: (value: string) => void;
}

export const CampaignFilters = ({
  selectedNetwork,
  selectedBudget,
  selectedDeadline,
  onNetworkChange,
  onBudgetChange,
  onDeadlineChange,
}: CampaignFiltersProps) => {
  return (
    <div className="bg-card rounded-lg border p-4">
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Filtre Réseau social */}
        <div className="space-y-2">
          <Label>Réseau social</Label>
          <Select value={selectedNetwork} onValueChange={onNetworkChange}>
            <SelectTrigger>
              <SelectValue placeholder="Tous les réseaux" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Tous les réseaux</SelectItem>
              <SelectItem value="instagram">
                <div className="flex items-center gap-2">
                  <Instagram className="h-4 w-4" />
                  Instagram
                </div>
              </SelectItem>
              <SelectItem value="snapchat">
                <div className="flex items-center gap-2">
                  <svg className="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12.206 2.024c-1.686 0-3.044.863-4.032 2.566-.686 1.182-.974 2.66-1.074 4.057-.075 1.043-.13 2.08-.31 3.017-.294 1.535-.926 2.66-2.03 3.604-.187.16-.382.31-.586.453-.227.158-.36.4-.36.655 0 .39.29.71.665.756.75.093 1.526.134 2.29.197 1.007.084 2.04.168 3.047.337.156.026.232.058.28.186.364.947 1.067 1.515 2.04 1.697.165.03.337.046.505.046.618 0 1.127-.21 1.486-.616.23-.26.396-.577.5-.927.048-.162.115-.204.275-.232 1.006-.177 2.042-.254 3.05-.337.766-.063 1.54-.104 2.29-.197.375-.046.665-.366.665-.756 0-.255-.133-.497-.36-.655-.204-.143-.4-.293-.586-.453-1.104-.944-1.736-2.07-2.03-3.604-.18-.937-.235-1.974-.31-3.017-.1-1.397-.388-2.875-1.074-4.057-.988-1.703-2.346-2.566-4.032-2.566z"/>
                  </svg>
                  Snapchat
                </div>
              </SelectItem>
              <SelectItem value="facebook">
                <div className="flex items-center gap-2">
                  <Facebook className="h-4 w-4" />
                  Facebook
                </div>
              </SelectItem>
              <SelectItem value="whatsapp">
                <div className="flex items-center gap-2">
                  <MessageCircle className="h-4 w-4" />
                  WhatsApp
                </div>
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        {/* Filtre Budget */}
        <div className="space-y-2">
          <Label>Budget</Label>
          <Select value={selectedBudget} onValueChange={onBudgetChange}>
            <SelectTrigger>
              <SelectValue placeholder="Tous les budgets" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Tous les budgets</SelectItem>
              <SelectItem value="low">Moins de 5,000 FCFA</SelectItem>
              <SelectItem value="medium">5,000 - 10,000 FCFA</SelectItem>
              <SelectItem value="high">Plus de 10,000 FCFA</SelectItem>
            </SelectContent>
          </Select>
        </div>

        {/* Filtre Date limite */}
        <div className="space-y-2">
          <Label>Date limite</Label>
          <Select value={selectedDeadline} onValueChange={onDeadlineChange}>
            <SelectTrigger>
              <SelectValue placeholder="Toutes les dates" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Toutes les dates</SelectItem>
              <SelectItem value="urgent">Urgent (moins de 3 jours)</SelectItem>
              <SelectItem value="week">Cette semaine (3-7 jours)</SelectItem>
              <SelectItem value="month">Ce mois</SelectItem>
            </SelectContent>
          </Select>
        </div>
      </div>
    </div>
  );
};
