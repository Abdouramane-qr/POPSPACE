import { useState } from "react";
import { Bell } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
  DropdownMenuSeparator,
} from "@/components/ui/dropdown-menu";
import { useNotifications } from "@/hooks/useNotifications";
import { useNavigate } from "react-router-dom";
import { formatDistanceToNow } from "date-fns";
import { fr } from "date-fns/locale";
import {
  PartyPopper,
  CheckCircle,
  XCircle,
  Briefcase,
  DollarSign,
  Clock,
  MessageCircle,
  Instagram,
} from "lucide-react";

const getNotificationIcon = (type: string) => {
  const icons: Record<string, any> = {
    account_validated: PartyPopper,
    social_verified: CheckCircle,
    social_rejected: XCircle,
    new_opportunity: Briefcase,
    application_accepted: CheckCircle,
    application_rejected: XCircle,
    payment_received: DollarSign,
    deadline_approaching: Clock,
    new_message: MessageCircle,
  };

  const Icon = icons[type] || Instagram;
  return Icon;
};

const getNotificationColor = (type: string) => {
  const colors: Record<string, string> = {
    account_validated: "text-green-500",
    social_verified: "text-blue-500",
    social_rejected: "text-red-500",
    new_opportunity: "text-purple-500",
    application_accepted: "text-green-500",
    application_rejected: "text-red-500",
    payment_received: "text-yellow-500",
    deadline_approaching: "text-orange-500",
    new_message: "text-blue-500",
  };

  return colors[type] || "text-slate-400";
};

export function NotificationBell() {
  const { notifications, unreadCount, markAsRead } = useNotifications();
  const navigate = useNavigate();
  const [isOpen, setIsOpen] = useState(false);

  const recentNotifications = notifications.slice(0, 5);

  const handleNotificationClick = async (notification: any) => {
    await markAsRead(notification.id);
    
    if (notification.link) {
      navigate(notification.link);
    }
    
    setIsOpen(false);
  };

  return (
    <DropdownMenu open={isOpen} onOpenChange={setIsOpen}>
      <DropdownMenuTrigger asChild>
        <Button variant="ghost" size="icon" className="relative">
          <Bell className="h-5 w-5" />
          {unreadCount > 0 && (
            <Badge
              variant="destructive"
              className="absolute -top-1 -right-1 h-5 w-5 flex items-center justify-center p-0 text-xs animate-pulse"
            >
              {unreadCount > 9 ? "9+" : unreadCount}
            </Badge>
          )}
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end" className="w-80 max-h-[400px] overflow-y-auto">
        <div className="flex items-center justify-between p-2">
          <h3 className="font-semibold">Notifications</h3>
          {unreadCount > 0 && (
            <Badge variant="secondary" className="text-xs">
              {unreadCount} nouvelle{unreadCount > 1 ? "s" : ""}
            </Badge>
          )}
        </div>
        <DropdownMenuSeparator />

        {recentNotifications.length === 0 ? (
          <div className="p-4 text-center text-sm text-muted-foreground">
            Aucune notification
          </div>
        ) : (
          <>
            {recentNotifications.map((notification) => {
              const Icon = getNotificationIcon(notification.type);
              const iconColor = getNotificationColor(notification.type);

              return (
                <DropdownMenuItem
                  key={notification.id}
                  className="flex items-start gap-3 p-3 cursor-pointer hover:bg-accent"
                  onClick={() => handleNotificationClick(notification)}
                >
                  <div className={`mt-0.5 ${iconColor}`}>
                    <Icon className="h-5 w-5" />
                  </div>
                  <div className="flex-1 space-y-1">
                    <div className="flex items-start justify-between gap-2">
                      <p className="text-sm font-medium leading-none">
                        {notification.title}
                      </p>
                      {!notification.is_read && (
                        <Badge variant="default" className="text-xs px-1.5 py-0">
                          New
                        </Badge>
                      )}
                    </div>
                    <p className="text-xs text-muted-foreground line-clamp-2">
                      {notification.message}
                    </p>
                    <p className="text-xs text-muted-foreground">
                      {formatDistanceToNow(new Date(notification.created_at), {
                        addSuffix: true,
                        locale: fr,
                      })}
                    </p>
                  </div>
                </DropdownMenuItem>
              );
            })}

            <DropdownMenuSeparator />
            <DropdownMenuItem
              className="justify-center text-primary cursor-pointer"
              onClick={() => {
                navigate("/dashboard/notifications");
                setIsOpen(false);
              }}
            >
              Voir toutes les notifications
            </DropdownMenuItem>
          </>
        )}
      </DropdownMenuContent>
    </DropdownMenu>
  );
}
