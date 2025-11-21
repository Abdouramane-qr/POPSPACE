import { useNavigate } from "react-router-dom";
import { formatDistanceToNow } from "date-fns";
import { fr } from "date-fns/locale";
import { 
  FileText, 
  DollarSign, 
  CheckCircle, 
  XCircle, 
  Clock, 
  Award, 
  Info,
  Check,
  Bell
} from "lucide-react";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { ScrollArea } from "@/components/ui/scroll-area";
import { Separator } from "@/components/ui/separator";
import { useNotifications, NotificationType } from "@/contexts/NotificationsContext";
import { cn } from "@/lib/utils";

interface NotificationsListProps {
  compact?: boolean;
}

const getNotificationIcon = (type: NotificationType) => {
  const iconClass = "h-5 w-5";
  switch (type) {
    case "campaign":
      return <FileText className={cn(iconClass, "text-primary")} />;
    case "payment":
      return <DollarSign className={cn(iconClass, "text-green-500")} />;
    case "validation":
      return <CheckCircle className={cn(iconClass, "text-green-500")} />;
    case "rejection":
      return <XCircle className={cn(iconClass, "text-red-500")} />;
    case "reminder":
      return <Clock className={cn(iconClass, "text-orange-500")} />;
    case "badge":
      return <Award className={cn(iconClass, "text-yellow-500")} />;
    case "system":
      return <Info className={cn(iconClass, "text-blue-500")} />;
    default:
      return <Info className={iconClass} />;
  }
};

export const NotificationsList = ({ compact = false }: NotificationsListProps) => {
  const navigate = useNavigate();
  const { notifications, markAsRead, markAllAsRead } = useNotifications();

  const displayedNotifications = compact ? notifications.slice(0, 5) : notifications;

  const handleNotificationClick = (id: string, actionUrl?: string) => {
    markAsRead(id);
    if (actionUrl) {
      navigate(actionUrl);
    }
  };

  return (
    <div className="flex flex-col">
      {/* Header */}
      <div className="flex items-center justify-between p-4 border-b">
        <h3 className="font-semibold text-foreground">Notifications</h3>
        {notifications.some(n => !n.read) && (
          <Button
            variant="ghost"
            size="sm"
            onClick={markAllAsRead}
            className="text-xs h-8"
          >
            <Check className="h-3 w-3 mr-1" />
            Tout marquer comme lu
          </Button>
        )}
      </div>

      {/* List */}
      <ScrollArea className={cn(compact ? "h-[400px]" : "h-[500px]")}>
        <div className="p-2">
          {displayedNotifications.length === 0 ? (
            <div className="flex flex-col items-center justify-center py-8 text-center">
              <Bell className="h-12 w-12 text-muted-foreground mb-2" />
              <p className="text-sm text-muted-foreground">Aucune notification</p>
            </div>
          ) : (
            displayedNotifications.map((notification) => (
              <button
                key={notification.id}
                onClick={() => handleNotificationClick(notification.id, notification.actionUrl)}
                className={cn(
                  "w-full p-3 rounded-lg text-left transition-colors hover:bg-muted/50",
                  !notification.read && "bg-muted/30"
                )}
              >
                <div className="flex gap-3">
                  <div className="flex-shrink-0 mt-0.5">
                    {getNotificationIcon(notification.type)}
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className={cn(
                      "text-sm",
                      !notification.read ? "font-medium text-foreground" : "text-muted-foreground"
                    )}>
                      {notification.message}
                    </p>
                    <div className="flex items-center gap-2 mt-1">
                      <span className="text-xs text-muted-foreground">
                        {formatDistanceToNow(notification.timestamp, { 
                          addSuffix: true, 
                          locale: fr 
                        })}
                      </span>
                      {!notification.read && (
                        <Badge variant="secondary" className="text-xs px-1.5 py-0">
                          Nouveau
                        </Badge>
                      )}
                    </div>
                  </div>
                </div>
              </button>
            ))
          )}
        </div>
      </ScrollArea>

      {/* Footer */}
      {compact && notifications.length > 5 && (
        <>
          <Separator />
          <div className="p-3">
            <Button
              variant="ghost"
              className="w-full"
              onClick={() => navigate("/dashboard/notifications")}
            >
              Voir toutes les notifications
            </Button>
          </div>
        </>
      )}
    </div>
  );
};
