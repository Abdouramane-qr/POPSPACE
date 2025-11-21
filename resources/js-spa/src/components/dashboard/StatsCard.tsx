import { LucideIcon } from "lucide-react";
import { Card, CardContent } from "@/components/ui/card";
import { cn } from "@/lib/utils";

interface StatsCardProps {
  title: string;
  value: string;
  icon: LucideIcon;
  iconColor?: string;
  bgColor?: string;
}

export const StatsCard = ({
  title,
  value,
  icon: Icon,
  iconColor = "text-primary",
  bgColor = "bg-accent",
}: StatsCardProps) => {
  return (
    <Card className="hover:shadow-md transition-shadow">
      <CardContent className="p-4 md:p-6">
        <div className="flex items-center justify-between gap-2">
          <div className="space-y-0.5 md:space-y-1 min-w-0 flex-1">
            <p className="text-xs md:text-sm font-medium text-muted-foreground truncate">{title}</p>
            <p className="text-lg md:text-2xl font-bold text-foreground truncate">{value}</p>
          </div>
          <div className={cn("p-2 md:p-3 rounded-full flex-shrink-0", bgColor)}>
            <Icon className={cn("h-4 w-4 md:h-6 md:w-6", iconColor)} />
          </div>
        </div>
      </CardContent>
    </Card>
  );
};
